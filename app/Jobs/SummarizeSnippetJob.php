<?php

namespace App\Jobs;

use App\Models\Snippet;
use App\Services\OllamaService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SummarizeSnippetJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // We pass the snippet model to the job
    public function __construct(public Snippet $snippet) {}

    public function handle(OllamaService $ai): void
    {
        // Call the service and save the result to the snippet
        $summary = $ai->summarizeSnippet($this->snippet->content);
        
        $this->snippet->update([
            'summary' => $summary
        ]);
    }
}