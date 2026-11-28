<?php

namespace App\Domain\Dashboard\Onboardings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class OnboardingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->collection('onboarding')
                    ->label(__('dashboard.onboarding.image')),

                TextColumn::make('title')
                    ->label(__('dashboard.onboarding.title_ar'))
                    ->getStateUsing(fn ($record) => $record->getTranslation('title', 'ar'))
                    ->searchable(),

                TextColumn::make('order')
                    ->label(__('dashboard.onboarding.order'))
                    ->numeric()
                    ->sortable(),



                ToggleColumn::make('is_active')
                    ->label(__('dashboard.onboarding.is_active')),
            ])

            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
