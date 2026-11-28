<?php

namespace App\Domain\Dashboard\CancelReasons\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CancelReasonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label(__('dashboard.cancel_reason.name'))
                    ->weight('bold')
                    ->formatStateUsing(fn ($record) => $record->getTranslation('name', app()->getLocale())),

                IconColumn::make('is_active')
                    ->boolean()
                    ->label(__('dashboard.cancel_reason.status'))
                    ->sortable()
                    ->action(function ($record) {
                        $record->update(['is_active' => !$record->is_active]);
                    })
                    ->tooltip('Click to toggle status'),

                TextColumn::make('reservations_count')
                    ->label(__('dashboard.cancel_reason.usage_count'))
                    ->counts('reservations')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime('m-d H:i a')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label(__('dashboard.cancel_reason.created_at')),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label(__('dashboard.cancel_reason.status'))
                    ->boolean()
                    ->trueLabel(__('dashboard.loyalty_setting.active_only'))
                    ->falseLabel(__('dashboard.loyalty_setting.inactive_only'))
                    ->native(false),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}

