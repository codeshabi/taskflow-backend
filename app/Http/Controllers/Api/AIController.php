<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeminiAIService;
use Illuminate\Http\Request;

class AIController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiAIService $geminiService)
    {
        $this->geminiService = $geminiService;
    }

    public function generateDescription(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'context' => 'nullable|string|max:500'
        ]);

        try {
            \Log::info('AI Controller: Generating description', [
                'title' => $request->title,
                'has_context' => !empty($request->context)
            ]);
            
            $description = $this->geminiService->generateTaskDescription(
                $request->title,
                $request->context
            );

            \Log::info('AI Controller: Successfully generated description', [
                'length' => strlen($description)
            ]);

            return response()->json([
                'success' => true,
                'description' => $description
            ]);
        } catch (\Exception $e) {
            \Log::error('AI Controller Error', [
                'message' => $e->getMessage(),
                'title' => $request->title
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to generate description',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}