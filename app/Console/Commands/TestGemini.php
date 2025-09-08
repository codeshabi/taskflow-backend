<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GeminiAIService;

class TestGemini extends Command
{
    protected $signature = 'test:gemini';
    protected $description = 'Test Gemini AI service';

    public function handle()
    {
        $this->info('Testing Gemini AI Service...');
        
        try {
            $geminiService = app(GeminiAIService::class);
            $result = $geminiService->generateTaskDescription('Complete project documentation', 'This is a test task');
            
            $this->info('Success! Generated description:');
            $this->line($result);
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}