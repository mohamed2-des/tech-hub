<?php

namespace App\Jobs;

use App\Core\Helpers\Firebase\NotificationSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class SendFcmChunkJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 30;

    private object $notification;

    private array $tokens;

    public function __construct(object $notification, array $tokens)
    {
        $this->notification = $notification;
        $this->tokens = $tokens;
    }

    public function handle(NotificationSender $sender): void
    {
        $sender->sendNotification(
            $this->notification,
            $this->tokens
        );
    }

    public function failed(Throwable $exception): void
    {
        logger()->error('FCM Chunk Job Failed', [
            'error' => $exception->getMessage(),
            'tokens_count' => count($this->tokens),
        ]);
    }
}
