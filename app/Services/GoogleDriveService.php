<?php

namespace App\Services;

use Google_Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;
use Google_Service_Drive_Permission;
use Illuminate\Http\UploadedFile;
use App\Models\User;
use Exception;

class GoogleDriveService
{
    protected $client;
    protected $driveService;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect'));
        $this->client->addScope([
            Google_Service_Drive::DRIVE_FILE,
            Google_Service_Drive::DRIVE
        ]);
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
    }

    public function uploadFile(UploadedFile $file, User $user): Google_Service_Drive_DriveFile
    {
        $this->authenticateUser($user);
        $this->driveService = new Google_Service_Drive($this->client);

        $driveFile = new Google_Service_Drive_DriveFile();
        $driveFile->setName($file->getClientOriginalName());

        $result = $this->driveService->files->create(
            $driveFile,
            [
                'data' => file_get_contents($file->path()),
                'mimeType' => $file->getMimeType(),
                'uploadType' => 'multipart',
                'fields' => 'id,name,webViewLink,webContentLink'
            ]
        );

        // Make file accessible by anyone with the link
        $this->setFilePermissions($result->getId());

        return $result;
    }

    protected function authenticateUser(User $user): void
    {
        $tokens = is_string($user->google_access_token) 
            ? json_decode($user->google_access_token, true) 
            : $user->google_access_token;

        if (!$tokens) {
            throw new Exception('No Google access token found');
        }

        $this->client->setAccessToken($tokens);

        // Check if token is expired and refresh if needed
        if ($this->client->isAccessTokenExpired()) {
            if ($user->google_refresh_token) {
                $this->client->setRefreshToken($user->google_refresh_token);
                $newTokens = $this->client->fetchAccessTokenWithRefreshToken();
                
                if (isset($newTokens['error'])) {
                    throw new Exception('Failed to refresh Google token: ' . $newTokens['error']);
                }

                // Update user tokens
                $user->update([
                    'google_access_token' => json_encode($newTokens)
                ]);
                
                $this->client->setAccessToken($newTokens);
            } else {
                throw new Exception('Google token expired and no refresh token available');
            }
        }
    }

    protected function setFilePermissions(string $fileId): void
    {
        try {
            $permission = new Google_Service_Drive_Permission();
            $permission->setRole('reader');
            $permission->setType('anyone');
            
            $this->driveService->permissions->create($fileId, $permission);
        } catch (Exception $e) {
            // Log but don't fail the upload if permissions can't be set
            \Log::warning('Failed to set Google Drive file permissions: ' . $e->getMessage());
        }
    }

    public function deleteFile(string $fileId, User $user): void
    {
        if (str_starts_with($fileId, 'local_')) {
            // Handle local file deletion
            $fileName = str_replace('local_', '', $fileId);
            $filePath = storage_path('app/public/documents/' . $fileName);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            return;
        }

        $this->authenticateUser($user);
        $this->driveService = new Google_Service_Drive($this->client);
        $this->driveService->files->delete($fileId);
    }

    public function getAuthUrl(): string
    {
        return $this->client->createAuthUrl();
    }

    public function getAccessToken(string $code): array
    {
        return $this->client->fetchAccessTokenWithAuthCode($code);
    }
}