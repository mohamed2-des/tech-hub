<?php

namespace App\Domain\Dashboard\Users\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('media')->withCount(['interests', 'comments']))
            ->columns([
                ImageColumn::make('avatar_url')
                    ->label(__('dashboard.reader.avatar'))
                    ->circular(),
                TextColumn::make('name')
                    ->label(__('dashboard.reader.name'))
                    ->weight('bold')
                    ->placeholder(__('dashboard.reader.deleted'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('dashboard.reader.email'))
                    ->searchable()
                    ->copyable(),
                IconColumn::make('email_verified_at')
                    ->label(__('dashboard.reader.verified'))
                    ->boolean()
                    ->getStateUsing(fn ($record) => $record->email_verified_at !== null),
                IconColumn::make('google_id')
                    ->label(__('dashboard.reader.google'))
                    ->boolean()
                    ->getStateUsing(fn ($record) => $record->google_id !== null)
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-minus')
                    ->falseColor('gray'),
                TextColumn::make('interests_count')
                    ->label(__('dashboard.reader.interests'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('comments_count')
                    ->label(__('dashboard.reader.comments_count'))
                    ->numeric()
                    ->sortable(),
                // Turning this off suspends the reader and signs them out everywhere (User::booted)
                ToggleColumn::make('is_active')
                    ->label(__('dashboard.reader.is_active')),
                TextColumn::make('created_at')
                    ->label(__('dashboard.reader.joined_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('email_verified_at')
                    ->label(__('dashboard.reader.verified'))
                    ->nullable()
                    ->native(false),
                TernaryFilter::make('is_active')->label(__('dashboard.reader.is_active'))->native(false),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
