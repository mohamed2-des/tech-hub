<?php

namespace App\Domain\Dashboard\CouponUsages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CouponUsagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label(__('dashboard.coupon_usage.id'))
                    ->label("#")
                    ->sortable(),

                TextColumn::make('coupon.code')
                    ->label(__('dashboard.coupon_usage.coupon'))
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('coupon.name')
                    ->label(__('dashboard.coupon_usage.coupon_name'))
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('user.name')
                    ->label(__('dashboard.coupon_usage.user'))
                    ->formatStateUsing(fn ($record) => $record->user?->name)
                    ->searchable(['name', 'email'])
                    ->sortable(),

                TextColumn::make('user.email')
                    ->label(__('dashboard.coupon_usage.user_email'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('discount_amount')
                    ->label(__('dashboard.coupon_usage.discount_amount'))
                    ->formatStateUsing(fn ($state) => number_format($state, 2))
                    ->sortable()
                    ->badge()
                    ->color('success'),

                TextColumn::make('used_at')
                    ->label(__('dashboard.coupon_usage.used_at'))
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('dashboard.coupon_usage.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('coupon_id')
                    ->label(__('dashboard.coupon_usage.coupon'))
                    ->relationship('coupon', 'code')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('user_id')
                    ->label(__('dashboard.coupon_usage.user'))
                    ->relationship('user', 'name')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->searchable(['name', 'email'])
                    ->preload(),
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
            ->defaultSort('used_at', 'desc');
    }
}
