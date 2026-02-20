<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class OllamaService
{
    // Updated to use the 127.0.0.1 IP for better local resolution
    protected string $baseUrl = 'http://127.0.0.1:11434/api/generate';

    public function summarizeSnippet(string $code): string
    {
        try {
            $response = Http::timeout(60)->post($this->baseUrl, [
                'model' => 'codellama:7b', // CHANGED THIS TO MATCH YOUR LIST
                'prompt' => "Provide a 10-word summary of this code : \n\n" . $code,
                'stream' => false,
            ]);

            if ($response->successful()) {
                return $response->json('response');
            }

            return 'AI Error: ' . $response->status();
            
        } catch (\Exception $e) {
            // This catches connection timeouts or refused connections
            return 'AI Service unavailable: ' . $e->getMessage();
        }
    }
}