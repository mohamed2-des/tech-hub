<?php

namespace App\Domain\Dashboard\NewsletterSubscribers\Tables;

use App\Enums\Shared\LangEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class NewsletterSubscribersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')
                    ->label(__('dashboard.newsletter_subscribers.email'))
                    ->searchable()
                    ->copyable(),
                TextColumn::make('lang')
                    ->label(__('dashboard.newsletter_subscribers.lang'))
                    ->formatStateUsing(fn ($state) => (int) $state === LangEnum::ENGLISH->value
                        ? __('dashboard.lang_options.en')
                        : __('dashboard.lang_options.ar'))
                    ->badge(),
                IconColumn::make('is_active')
                    ->label(__('dashboard.newsletter_subscribers.is_active'))
                    ->boolean()
                    ->action(fn ($record) => $record->update(['is_active' => ! $record->is_active])),
                TextColumn::make('created_at')
                    ->label(__('dashboard.newsletter_subscribers.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label(__('dashboard.newsletter_subscribers.is_active'))->native(false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
