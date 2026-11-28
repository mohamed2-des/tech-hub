<?php

namespace App\Domain\Dashboard\ContactUs\Tables;

use Filament\Tables\Table;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;

class ContactUsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('dashboard.contact_us.name'))
                    ->sortable()
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('email')
                    ->label(__('dashboard.contact_us.email'))
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email copied!'),

                TextColumn::make('phone')
                    ->label(__('dashboard.contact_us.phone'))
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Phone copied!'),

                TextColumn::make('subject')
                    ->label(__('dashboard.contact_us.subject'))
                    ->searchable()
                    ->limit(30)
                    ->badge()
                    ->color('info'),

                TextColumn::make('message')
                    ->label(__('dashboard.contact_us.message'))
                    ->searchable()
                    ->limit(50)
                    ->wrap(),

                IconColumn::make('is_read')
                    ->label(__('dashboard.contact_us.is_read'))
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable()
                    ->action(function ($record) {
                        $record->update(['is_read' => !$record->is_read]);
                    })
                    ->tooltip('Click to toggle read status'),

                TextColumn::make('created_at')
                    ->label(__('dashboard.contact_us.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                TernaryFilter::make('is_read')
                    ->label(__('dashboard.contact_us.read_status'))
                    ->placeholder(__('dashboard.contact_us.all'))
                    ->trueLabel(__('dashboard.contact_us.read_only'))
                    ->falseLabel(__('dashboard.contact_us.unread_only'))
                    ->native(false),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}

