<?php

namespace App\Domain\Dashboard\WithdrawalRequests\Tables;

use App\Models\WithdrawalRequest\WithdrawalRequest;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class WithdrawalRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label(__('dashboard.withdrawal_requests.code'))
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('user.name')
                    ->label(__('dashboard.withdrawal_requests.user'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('amount')
                    ->label(__('dashboard.withdrawal_requests.amount'))
                    ->money('SAR')
                    ->sortable(),

                TextColumn::make('status')
                    ->label(__('dashboard.withdrawal_requests.status_label'))
                    ->formatStateUsing(fn ($record) => $record->status_label)
                    ->badge()
                    ->color(fn ($record) => $record->status_color)
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('dashboard.withdrawal_requests.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('dashboard.withdrawal_requests.status_label'))
                    ->options([
                        (string) WithdrawalRequest::STATUS_PENDING => __('dashboard.withdrawal_requests.status.pending'),
                        (string) WithdrawalRequest::STATUS_APPROVED => __('dashboard.withdrawal_requests.status.approved'),
                        (string) WithdrawalRequest::STATUS_REJECTED => __('dashboard.withdrawal_requests.status.rejected'),
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
