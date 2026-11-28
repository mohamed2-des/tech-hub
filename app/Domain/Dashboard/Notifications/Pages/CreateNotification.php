<?php

namespace App\Domain\Dashboard\Notifications\Pages;

use App\Domain\Dashboard\Notifications\NotificationResource;
use App\Models\User\User;
use App\Notifications\SystemNotification;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Notification as LaravelNotification;

class CreateNotification extends Page
{
    protected static string $resource = NotificationResource::class;

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('dashboard.notifications.send_notification');
    }

    public function getTitle(): string
    {
        return __('dashboard.notifications.send_notification');
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $this->makeSchema()
            ->schema(NotificationResource::form($schema)->getComponents())
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('create')
                ->footer([
                    Actions::make([
                        Action::make('create')
                            ->label(__('dashboard.notifications.send_notification'))
                            ->submit('create'),
                    ]),
                ]),
        ]);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $recipientType = $data['recipient_type'];
        $title = $data['title'];
        $body = $data['body'];

        $totalSent = 0;

        // Handle different recipient types with appropriate methods
        switch ($recipientType) {
            case 'users':
                $users = $this->getUsers();
                if ($users->isNotEmpty()) {
                    LaravelNotification::send(
                        $users,
                        new SystemNotification(
                            $title,
                            $body,
                            'system',
                            [],
                            asset('images/color-logo.png')

                        )
                    );
                    $totalSent = $users->count();
                }
                break;

           


        

            case 'all':
                $allRecipients = $this->getAllRecipients();
                // Send to users
                $users = $allRecipients['users'] ?? collect();
                if ($users->isNotEmpty()) {
                    LaravelNotification::send(
                        $users,
                        new SystemNotification(
                            $title,
                            $body,
                            'system',
                            []
                        )
                    );
                    $totalSent += $users->count();
                }

                

               
        }

        if ($totalSent === 0) {
            Notification::make()
                ->warning()
                ->title('تنبيه')
                ->body('لا يوجد مستلمين نشطين لاستلام الإشعار.')
                ->send();

            return;
        }

        Notification::make()
            ->success()
            ->title('تم الإرسال بنجاح')
            ->body("تم إرسال الإشعار إلى {$totalSent} مستلم")
            ->send();

        $this->form->fill();
    }

    /**
     * Get recipients based on the selected recipient type.
     *
     * @return \Illuminate\Support\Collection|array
     */
    private function getRecipients(string $recipientType, array $data)
    {
        return match ($recipientType) {
            'users' => $this->getUsers(),
            'all' => $this->getAllRecipients(),
            default => collect(),
        };
    }

    /**
     * Get active users (clients).
     *
     * @return \Illuminate\Support\Collection
     */
    private function getUsers()
    {
        return User::query()
            ->where('is_active', true)
            ->get();
    }



    /**
     * Get all recipients organized by type.
     *
     * @return array<string, \Illuminate\Support\Collection>
     */
    private function getAllRecipients(): array
    {
        return [
            'users' => $this->getUsers(),
        ];
    }
}
