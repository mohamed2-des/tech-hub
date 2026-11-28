<?php

namespace App\Domain\Dashboard\WithdrawalRequests\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WithdrawalRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.withdrawal_requests.request_info'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('code')
                                    ->label(__('dashboard.withdrawal_requests.code'))
                                    ->copyable()
                                    ->badge()
                                    ->color('primary'),
                                TextEntry::make('status')
                                    ->label(__('dashboard.withdrawal_requests.status_label'))
                                    ->formatStateUsing(fn ($record) => $record->status_label)
                                    ->badge()
                                    ->color(fn ($record) => $record->status_color),
                                TextEntry::make('user.name')
                                    ->label(__('dashboard.withdrawal_requests.user')),
                                TextEntry::make('amount')
                                    ->label(__('dashboard.withdrawal_requests.amount'))
                                    ->money('SAR'),
                                TextEntry::make('created_at')
                                    ->label(__('dashboard.withdrawal_requests.created_at'))
                                    ->dateTime(),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make(__('dashboard.withdrawal_requests.bank_details'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('bank_details_snapshot.bank_name')
                                    ->label(__('dashboard.withdrawal_requests.bank_name')),
                                TextEntry::make('bank_details_snapshot.account_holder_name')
                                    ->label(__('dashboard.withdrawal_requests.account_holder_name')),
                                TextEntry::make('bank_details_snapshot.iban')
                                    ->label(__('dashboard.withdrawal_requests.iban'))
                                    ->copyable(),
                                TextEntry::make('bank_details_snapshot.account_number')
                                    ->label(__('dashboard.withdrawal_requests.account_number'))
                                    ->copyable(),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->visible(fn ($record) => ! empty($record->bank_details_snapshot)),

                Section::make(__('dashboard.withdrawal_requests.processing_info'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('processed_at')
                                    ->label(__('dashboard.withdrawal_requests.processed_at'))
                                    ->dateTime()
                                    ->placeholder('—'),
                                TextEntry::make('processedBy.name')
                                    ->label(__('dashboard.withdrawal_requests.processed_by'))
                                    ->placeholder('—'),
                                TextEntry::make('transaction_reference')
                                    ->label(__('dashboard.withdrawal_requests.transaction_reference'))
                                    ->placeholder('—')
                                    ->columnSpanFull(),
                                TextEntry::make('admin_note')
                                    ->label(__('dashboard.withdrawal_requests.admin_note'))
                                    ->placeholder('—')
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->visible(fn ($record) => $record->processed_at !== null),
            ]);
    }
}
