<?php

namespace App\Jobs;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessMessageAnalyticsJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public $msg;

    public function __construct(Message $msg)
    {
        $this->msg = $msg;
    }

    public function handle()
    {
        $text = $this->msg->message;

        // Word count
        $wordCount = str_word_count($text);

        // Fake sentiment processing
        $sentiment = strlen($text) % 2 === 0 ? 'positive' : 'neutral';

        // Store analytics
        $this->msg->update([
            'word_count' => $wordCount,
            'sentiment'  => $sentiment,
        ]);
    }
}
