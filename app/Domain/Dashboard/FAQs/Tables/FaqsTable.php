<?php

namespace App\Domain\Dashboard\FAQs\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;

class FaqsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')
                    ->label(__('dashboard.faq.question'))
                    ->sortable()
                    ->searchable()
                    ->weight('bold')
                    ->formatStateUsing(fn($record) => $record->getTranslation('question', app()->getLocale())),

                TextColumn::make('answer')
                    ->label(__('dashboard.faq.answer'))
                    ->searchable()
                    ->limit(50)
                    ->formatStateUsing(fn($record) => $record->getTranslation('answer', app()->getLocale())),

                TextColumn::make('order')
                    ->label(__('dashboard.faq.order'))
                    ->sortable()
                    ->badge()
                    ->color('info'),

                IconColumn::make('is_active')
                    ->label(__('dashboard.faq.is_active'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable()
                    ->action(function ($record) {
                        $record->update(['is_active' => !$record->is_active]);
                    })
                    ->tooltip('Click to toggle status'),

                TextColumn::make('created_at')
                    ->label(__('dashboard.faq.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label(__('dashboard.faq.status'))
                    ->placeholder(__('dashboard.faq.all'))
                    ->trueLabel(__('dashboard.faq.active_only'))
                    ->falseLabel(__('dashboard.faq.inactive_only'))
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
            ->defaultSort('order', 'asc');
    }
}

