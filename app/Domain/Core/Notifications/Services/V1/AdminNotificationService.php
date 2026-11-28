<?php

namespace App\Domain\Core\Notifications\Services\V1;

class AdminNotificationService
{
    /**
     * Send notification to all admin users with permission (queued)
     */
    public static function notify(
        string $title,
        string $body,
        ?string $actionUrl = null,
        ?string $actionLabel = null,
        ?string $actionIcon = 'heroicon-o-eye',
        ?string $model = null,
    ): void {
        \App\Jobs\SendAdminNotification::dispatch(
            title: $title,
            body: $body,
            actionUrl: $actionUrl,
            actionLabel: $actionLabel,
            actionIcon: $actionIcon,
            model: $model,
        );
    }
}
