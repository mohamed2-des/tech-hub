<?php

namespace App\Notifications;

use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CenterDatabaseNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $title,
        public string $body,
        public ?string $actionUrl = null,
        public ?string $actionLabel = null,
        public ?string $actionIcon = 'heroicon-o-eye',
        public ?array $translationKeys = null,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        // Determine the notifiable's preferred language
        $lang = match ($notifiable->lang ?? 1) {
            2 => 'en',
            default => 'ar',
        };

        // Temporarily set locale for translation
        $currentLocale = app()->getLocale();
        app()->setLocale($lang);

        // Translate title and body for initial display
        $translatedTitle = __($this->title);
        $translatedBody = __($this->body);
        $translatedLabel = __($this->actionLabel ?? 'View');

        // Create Filament notification with translated text
        $notification = FilamentNotification::make()
            ->title($translatedTitle)
            ->body($translatedBody);

        if ($this->actionUrl) {
            $notification->actions([
                Action::make('view')
                    ->label($translatedLabel)
                    ->icon($this->actionIcon)
                    ->url($this->actionUrl),
            ]);
        }

        $databaseMessage = $notification->getDatabaseMessage();

        // Store translation keys in data for dynamic translation
        if ($this->translationKeys) {
            $databaseMessage['data']['translation_keys'] = $this->translationKeys;

            // Store original translation keys in the message for dynamic translation
            $databaseMessage['title'] = $this->title;
            $databaseMessage['body'] = $this->body;

            // Update action label to store translation key
            if (isset($databaseMessage['actions'][0])) {
                $databaseMessage['actions'][0]['label'] = $this->actionLabel ?? 'View';
            }
        }

        // Restore original locale
        app()->setLocale($currentLocale);

        return $databaseMessage;
    }
}
