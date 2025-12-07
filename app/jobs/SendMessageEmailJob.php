<?php

namespace App\Jobs;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendMessageEmailJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public $msg;

    public function __construct(Message $msg)
    {
        $this->msg = $msg;
    }

    public function handle()
    {
        // Example only — no need to create a Mailable
        Mail::raw("New message submitted: {$this->msg->message}", function ($mail) {
            $mail->to($this->msg->email)
                ->subject('Message Received');
        });
    }
}
