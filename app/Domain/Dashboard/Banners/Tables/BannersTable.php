<?php

namespace App\Domain\Dashboard\Banners\Tables;

use App\Models\Banner\Banner;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('image')
                    ->collection('banner_image')
                    ->label(__('dashboard.banner.image')),

                TextColumn::make('name')
                    ->label(__('dashboard.banner.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label(__('dashboard.banner.type'))
                    ->formatStateUsing(fn ($state): string => match ((int) $state) {
                        Banner::TYPE_LINK => __('dashboard.banner.type_link'),
                        Banner::TYPE_AUCTION => __('dashboard.banner.type_auction'),
                        default => (string) $state,
                    }),

                TextColumn::make('link')
                    ->label(__('dashboard.banner.link'))
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('auction.name')
                    ->label(__('dashboard.banner.auction'))
                    ->toggleable(isToggledHiddenByDefault: true),

                // TextColumn::make('order_column')
                //     ->label(__('dashboard.banner.order'))
                //     ->numeric()
                //     ->sortable(),

                ToggleColumn::make('is_active')
                    ->label(__('dashboard.banner.is_active')),
            ])
            ->reorderable('order_column')
            ->defaultSort('order_column')
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
