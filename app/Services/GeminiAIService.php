<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\UploadedFile;

class GeminiAIService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->apiUrl = config('services.gemini.api_url');
    }

    public function generateTaskDescription(string $title, ?string $context = null): string
    {
        $prompt = "Generate a professional task description for: '{$title}'";
        
        if ($context) {
            $prompt .= " Context: {$context}";
        }
        
        $prompt .= ". Keep it concise, actionable, and professional. Maximum 200 words.";

        return $this->makeRequest($prompt);
    }

    public function generateDocumentDescription(string $filename, string $mimeType): string
    {
        $fileType = $this->getFileTypeFromMime($mimeType);
        $prompt = "Generate a brief description for a {$fileType} document named '{$filename}'. Describe what this document likely contains based on its name and type. Keep it under 100 words.";

        return $this->makeRequest($prompt);
    }

    protected function makeRequest(string $prompt): string
    {
        try {
            if (!$this->apiKey) {
                \Log::error('Gemini API key not configured');
                return 'AI description unavailable - API key not configured.';
            }

            if (!$this->apiUrl) {
                \Log::error('Gemini API URL not configured');
                return 'AI description unavailable - API URL not configured.';
            }

            \Log::info('Making Gemini API request', [
                'url' => $this->apiUrl,
                'prompt_length' => strlen($prompt)
            ]);

            $response = Http::timeout(30)
                ->retry(3, 1000)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])->post($this->apiUrl . '?key=' . $this->apiKey, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'topK' => 40,
                        'topP' => 0.95,
                        'maxOutputTokens' => 1024,
                    ]
                ]);

            \Log::info('Gemini API Response Status: ' . $response->status());

            if ($response->successful()) {
                $data = $response->json();
                \Log::info('Gemini API Response Data: ' . json_encode($data));
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    $generatedText = $data['candidates'][0]['content']['parts'][0]['text'];
                    \Log::info('Successfully generated text: ' . substr($generatedText, 0, 100) . '...');
                    return trim($generatedText);
                } else {
                    \Log::error('Unexpected response structure', ['data' => $data]);
                    return 'Auto-generated description not available.';
                }
            } else {
                \Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'headers' => $response->headers()
                ]);
                return 'AI description temporarily unavailable (HTTP ' . $response->status() . ').';
            }
        } catch (\Exception $e) {
            \Log::error('Gemini AI Exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return 'AI description temporarily unavailable.';
        }
    }

    protected function getFileTypeFromMime(string $mimeType): string
    {
        $types = [
            'application/pdf' => 'PDF',
            'application/msword' => 'Word document',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'Word document',
            'application/vnd.ms-excel' => 'Excel spreadsheet',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'Excel spreadsheet',
            'image/jpeg' => 'JPEG image',
            'image/png' => 'PNG image',
            'text/plain' => 'text file',
        ];

        return $types[$mimeType] ?? 'file';
    }
}
