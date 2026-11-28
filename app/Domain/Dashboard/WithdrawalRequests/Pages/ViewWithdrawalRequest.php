<?php

namespace App\Domain\Dashboard\WithdrawalRequests\Pages;

use App\Domain\Dashboard\WithdrawalRequests\WithdrawalRequestResource;
use App\Models\WithdrawalRequest\WithdrawalRequestRepository;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Database\Eloquent\Model;

class ViewWithdrawalRequest extends ViewRecord
{
    protected static string $resource = WithdrawalRequestResource::class;

    protected function resolveRecord(int|string $key): Model
    {
        $record = parent::resolveRecord($key);
        $record->loadMissing(['user', 'processedBy']);

        return $record;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('accept')
                ->label(__('dashboard.withdrawal_requests.accept'))
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading(__('dashboard.withdrawal_requests.accept'))
                ->modalSubmitActionLabel(__('dashboard.withdrawal_requests.accept'))
                ->form([
                    Forms\Components\TextInput::make('transaction_reference')
                        ->label(__('dashboard.withdrawal_requests.transaction_reference'))
                        ->maxLength(255),
                ])
                ->visible(fn () => $this->record->isPending())
                ->action(function (array $data): void {
                    $repo = app(WithdrawalRequestRepository::class);
                    $repo->approve(
                        $this->record,
                        (int) auth('admin')->id(),
                        $data['transaction_reference'] ?: null
                    );
                    Notification::make()
                        ->title(__('dashboard.withdrawal_requests.accepted_success'))
                        ->success()
                        ->send();
                    $this->redirect(WithdrawalRequestResource::getUrl('view', ['record' => $this->record]));
                }),

            Actions\Action::make('reject')
                ->label(__('dashboard.withdrawal_requests.reject'))
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading(__('dashboard.withdrawal_requests.reject'))
                ->modalDescription(__('dashboard.withdrawal_requests.reject_confirm'))
                ->modalSubmitActionLabel(__('dashboard.withdrawal_requests.reject'))
                ->form([
                    Forms\Components\Textarea::make('admin_note')
                        ->label(__('dashboard.withdrawal_requests.admin_note'))
                        ->required()
                        ->rows(3)
                        ->helperText(__('dashboard.withdrawal_requests.admin_note_required')),
                ])
                ->visible(fn () => $this->record->isPending())
                ->action(function (array $data): void {
                    $repo = app(WithdrawalRequestRepository::class);
                    $repo->reject(
                        $this->record,
                        (int) auth('admin')->id(),
                        $data['admin_note']
                    );
                    Notification::make()
                        ->title(__('dashboard.withdrawal_requests.rejected_success'))
                        ->success()
                        ->send();
                    $this->redirect(WithdrawalRequestResource::getUrl('view', ['record' => $this->record]));
                }),
        ];
    }
}
