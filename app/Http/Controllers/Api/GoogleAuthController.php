<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;

class GoogleAuthController extends Controller
{
    protected $googleDriveService;

    public function __construct(GoogleDriveService $googleDriveService)
    {
        $this->googleDriveService = $googleDriveService;
    }

    public function getAuthUrl()
    {
        $authUrl = $this->googleDriveService->getAuthUrl();
        return response()->json(['auth_url' => $authUrl]);
    }

    public function handleCallback(Request $request)
    {
        if (!$request->has('code')) {
            return redirect('/app?error=google_auth_failed');
        }

        try {
            $tokens = $this->googleDriveService->getAccessToken($request->code);
            
            if (isset($tokens['error'])) {
                \Log::error('Google OAuth error: ' . $tokens['error']);
                return redirect('/app?error=google_connection_failed');
            }
            
            // Store tokens in session temporarily
            session(['google_tokens' => $tokens]);

            return redirect('/app?google_connected=1');
        } catch (\Exception $e) {
            \Log::error('Google OAuth callback error: ' . $e->getMessage());
            return redirect('/app?error=google_connection_failed');
        }
    }

    public function saveTokens(Request $request)
    {
        try {
            $tokens = session('google_tokens');
            if (!$tokens) {
                return response()->json(['error' => 'No tokens found in session'], 400);
            }

            $user = $request->user();
            if (!$user) {
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            // Ensure we have required tokens
            if (!isset($tokens['access_token'])) {
                return response()->json(['error' => 'Invalid token format'], 400);
            }

            $user->update([
                'google_access_token' => json_encode($tokens),
                'google_refresh_token' => $tokens['refresh_token'] ?? null,
            ]);

            // Clear session tokens
            session()->forget('google_tokens');

            return response()->json([
                'message' => 'Google Drive connected successfully',
                'has_refresh_token' => !empty($tokens['refresh_token'])
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to save Google tokens: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to save tokens: ' . $e->getMessage()], 500);
        }
    }

    public function disconnect(Request $request)
    {
        try {
            $user = $request->user();
            $user->update([
                'google_access_token' => null,
                'google_refresh_token' => null,
            ]);

            return response()->json(['message' => 'Google Drive disconnected successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to disconnect Google Drive'], 500);
        }
    }

    public function status(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'connected' => !empty($user->google_access_token),
            'has_refresh_token' => !empty($user->google_refresh_token)
        ]);
    }
}