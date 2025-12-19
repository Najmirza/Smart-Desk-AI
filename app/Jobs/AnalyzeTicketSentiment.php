<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class AnalyzeTicketSentiment implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public $ticket;

    /**
     * Create a new job instance.
     */
    public function __construct(\App\Models\Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    /**
     * Execute the job.
     */
    public function handle(\App\Services\AiService $aiService): void
    {
        if (!$this->ticket->description) {
            return;
        }

        $result = $aiService->analyzeSentiment($this->ticket->description);

        $this->ticket->update([
            'sentiment' => $result['sentiment'],
            'sentiment_score' => $result['score'],
        ]);
        
        // Log it optionally
        // Log::info("Ticket #{$this->ticket->id} sentiment: {$result['sentiment']}");
    }
}
