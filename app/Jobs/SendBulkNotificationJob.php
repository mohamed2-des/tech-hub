<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendBulkNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $notification;

    public array $tokens;

    public function __construct(object $notification, array $tokens)
    {
        $this->notification = $notification;
        $this->tokens = $tokens;
    }

    public function handle(): void
    {
        collect($this->tokens)
            ->chunk(500)
            ->each(function ($chunk) {
                SendFcmChunkJob::dispatch(
                    $this->notification,
                    $chunk->values()->toArray()
                );
            });
    }
}
