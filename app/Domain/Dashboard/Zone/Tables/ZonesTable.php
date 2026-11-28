<?php

namespace App\Domain\Dashboard\Zone\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Cache;

class ZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('dashboard.zone.id'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('name')
                    ->label(__('dashboard.zone.name'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),
                    
                    IconColumn::make('is_active')
                    ->label(__('dashboard.zone.status'))
                    ->boolean(),
                    
                TextColumn::make('created_at')
                    ->label(__('dashboard.zone.created_at')),
            ])
            ->recordActions([
                EditAction::make()
                    ->label(__('dashboard.zone.edit')),
                DeleteAction::make()
                    ->label(__('dashboard.zone.delete'))
                    ->after(function () {
                        // Clear zones cache after deleting
                        Cache::forget('zones:active');
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label(__('dashboard.zone.delete_selected'))
                        ->after(function () {
                            // Clear zones cache after bulk delete
                            Cache::forget('zones:active');
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}

