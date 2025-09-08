<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Document;
use App\Services\GoogleDriveService;
use App\Services\GeminiAIService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DocumentController extends Controller
{
    use AuthorizesRequests;

    protected $googleDriveService;
    protected $geminiService;

    public function __construct(GoogleDriveService $googleDriveService, GeminiAIService $geminiService)
    {
        $this->googleDriveService = $googleDriveService;
        $this->geminiService = $geminiService;
    }

    public function upload(Request $request, Task $task)
    {
        // Check if user owns the task
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'documents.*' => 'required|file|max:10240', // 10MB max
        ]);

        $uploadedDocuments = [];

        foreach ($request->file('documents') as $file) {
            try {
                // Generate AI description
                $aiDescription = $this->geminiService->generateDocumentDescription(
                    $file->getClientOriginalName(),
                    $file->getMimeType()
                );

                $googleDriveId = null;
                $googleDriveUrl = null;

                // Try to upload to Google Drive if user has tokens
                $user = $request->user();
                if ($user->google_access_token) {
                    try {
                        $driveFile = $this->googleDriveService->uploadFile($file, $user);
                        $googleDriveId = $driveFile->getId();
                        $googleDriveUrl = "https://drive.google.com/file/d/{$googleDriveId}/view";
                    } catch (\Exception $e) {
                        // If Google Drive fails, fall back to local storage
                        \Log::warning('Google Drive upload failed: ' . $e->getMessage());
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        $file->storeAs('documents', $fileName, 'public');
                        $googleDriveId = 'local_' . $fileName;
                        $googleDriveUrl = url('storage/documents/' . $fileName);
                    }
                } else {
                    // Store locally if no Google Drive token
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $file->storeAs('documents', $fileName, 'public');
                    $googleDriveId = 'local_' . $fileName;
                    $googleDriveUrl = url('storage/documents/' . $fileName);
                }
                
                $document = $task->documents()->create([
                    'name' => $file->getClientOriginalName(),
                    'google_drive_id' => $googleDriveId,
                    'google_drive_url' => $googleDriveUrl,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'ai_description' => $aiDescription,
                ]);

                $uploadedDocuments[] = $document;

            } catch (\Exception $e) {
                return response()->json([
                    'error' => "Failed to upload {$file->getClientOriginalName()}: " . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'message' => 'Documents uploaded successfully',
            'documents' => $uploadedDocuments
        ]);
    }

    public function destroy(Document $document)
    {
        // Check if user owns the task
        if ($document->task->user_id !== request()->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $this->googleDriveService->deleteFile($document->google_drive_id, request()->user());
            $document->delete();

            return response()->json(['message' => 'Document deleted successfully']);
        } catch (\Exception $e) {
            \Log::error('Failed to delete document: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to delete document: ' . $e->getMessage()], 500);
        }
    }
}