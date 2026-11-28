<?php

namespace App\Notifications;

use App\Channels\FcmChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SystemNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public array $title,      // ['ar' => '...', 'en' => '...']
        public array $body,       // ['ar' => '...', 'en' => '...']
        public ?string $type = null,  // 'reservations', 'chat', etc.
        public ?array $data = [],
        public ?string $imageUrl = null,  // Optional notification image URL
        public bool $fcmOnly = false
    ) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        $channels = $this->fcmOnly ? [] : ['database'];

        $hasToken = ! empty($notifiable->fcm_token);
        $notifyAllowed = $this->fcmOnly || ! empty($notifiable->is_notify);
        if ($hasToken && $notifyAllowed) {
            $channels[] = FcmChannel::class;
        }

        return $channels;
    }

    /**
     * Get the array representation of the notification for database storage.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'type' => $this->type,
            'data' => $this->data,
            'image_url' => $this->imageUrl,
        ];
    }

    /**
     * Get the FCM representation of the notification.
     * Uses lang column from user/providers: 1 = Arabic, 2 = English.
     */
    public function toFcm(object $notifiable): object
    {
        $lang = self::resolveLocaleFromLang($notifiable->lang ?? 1);

        return (object) [
            'title' => $this->title[$lang] ?? $this->title['ar'] ?? '',
            'body' => strip_tags($this->body[$lang] ?? $this->body['ar'] ?? ''),
            'type' => $this->type,
            'data' => $this->data,
            'image_url' => $this->imageUrl,
        ];
    }

    /**
     * Resolve locale string from lang column (users/providers tables).
     * Convention: 1 = Arabic, 2 = English.
     */
    public static function resolveLocaleFromLang(?int $lang): string
    {
        return match ($lang) {
            2 => 'en',
            default => 'ar',
        };
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'type' => $this->type,
            'data' => $this->data,
            'image_url' => $this->imageUrl,
        ];
    }
}
