<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use App\Jobs\SendMessageEmailJob;
use App\Jobs\ProcessMessageAnalyticsJob;

class MessageController extends Controller
{
    public function store(StoreMessageRequest $request)
    {
        // 1. Save message (sync only writing to DB)
        $msg = Message::create([
            'email'   => $request->email,
            'message' => $request->message,
        ]);

        // 2. Dispatch job for email
        SendMessageEmailJob::dispatch($msg);

        // 3. Dispatch job for analytics
        ProcessMessageAnalyticsJob::dispatch($msg);

        return response()->json([
            'status'  => 'queued',
            'message' => 'Your message has been submitted and is being processed.',
            'id'      => $msg->id
        ], 201);
    }
}
