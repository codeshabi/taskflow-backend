<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Google_Service_Drive;

class GoogleDriveTestController extends Controller
{
    protected $googleDriveService;

    public function __construct(GoogleDriveService $googleDriveService)
    {
        $this->googleDriveService = $googleDriveService;
    }

    public function testConnection(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user->google_access_token) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No Google access token found. Please connect Google Drive first.'
                ]);
            }

            // Test the connection by trying to list files
            $tokens = is_string($user->google_access_token) 
                ? json_decode($user->google_access_token, true) 
                : $user->google_access_token;

            $client = new \Google_Client();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));
            $client->setAccessToken($tokens);

            if ($client->isAccessTokenExpired()) {
                if ($user->google_refresh_token) {
                    $client->setRefreshToken($user->google_refresh_token);
                    $newTokens = $client->fetchAccessTokenWithRefreshToken();
                    
                    if (isset($newTokens['error'])) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Token refresh failed: ' . $newTokens['error']
                        ]);
                    }

                    $user->update(['google_access_token' => json_encode($newTokens)]);
                    $client->setAccessToken($newTokens);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Access token expired and no refresh token available'
                    ]);
                }
            }

            $driveService = new Google_Service_Drive($client);
            $files = $driveService->files->listFiles(['pageSize' => 1]);

            return response()->json([
                'status' => 'success',
                'message' => 'Google Drive connection successful',
                'token_info' => [
                    'has_access_token' => !empty($tokens['access_token']),
                    'has_refresh_token' => !empty($user->google_refresh_token),
                    'token_expired' => $client->isAccessTokenExpired()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Connection test failed: ' . $e->getMessage()
            ]);
        }
    }
}