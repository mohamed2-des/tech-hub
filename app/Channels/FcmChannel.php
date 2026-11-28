<?php

namespace App\Channels;

use App\Core\Helpers\Firebase\NotificationSender;
use App\Notifications\SystemNotification;
use Illuminate\Notifications\Notification;

class FcmChannel
{
    /**
     * Send the given notification.
     */
    public function send($notifiable, $notification): void
    {
        if (empty($notifiable->fcm_token)) {
            return;
        }

        $skipNotifyCheck = $notification instanceof SystemNotification && $notification->fcmOnly;
        if (! $skipNotifyCheck && empty($notifiable->is_notify)) {
            return;
        }

        // Get the FCM representation of the notification
        $fcmData = $notification->toFcm($notifiable);

        // Send notification using existing Firebase helper
        $sender = new NotificationSender;
        $sender->sendNotification($fcmData, [$notifiable->fcm_token]);
    }
}
