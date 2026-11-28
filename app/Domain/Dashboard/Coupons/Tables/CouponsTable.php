<?php

namespace App\Domain\Dashboard\Coupons\Tables;

use App\Models\Coupon\Coupon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CouponsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label(__('dashboard.coupon.code'))
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('name')
                    ->label(__('dashboard.coupon.name'))
                    ->searchable()
                    ->sortable(),

                BadgeColumn::make('type')
                    ->label(__('dashboard.coupon.type'))
                    ->formatStateUsing(fn ($state) => $state == Coupon::TYPE_PERCENTAGE 
                        ? __('dashboard.coupon.type_percentage') 
                        : __('dashboard.coupon.type_fixed'))
                    ->colors([
                        'primary' => Coupon::TYPE_PERCENTAGE,
                        'success' => Coupon::TYPE_FIXED_AMOUNT,
                    ]),

                TextColumn::make('amount')
                    ->label(__('dashboard.coupon.amount'))
                    ->formatStateUsing(fn ($record) => $record->type == Coupon::TYPE_PERCENTAGE 
                        ? $record->amount . '%' 
                        : number_format($record->amount, 2))
                    ->sortable(),

                TextColumn::make('max_discount_amount')
                    ->label(__('dashboard.coupon.max_discount'))
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 2) : '-')
                    ->toggleable(),

                TextColumn::make('start_date')
                    ->label(__('dashboard.coupon.start_date'))
                    ->date('Y-m-d')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('end_date')
                    ->label(__('dashboard.coupon.end_date'))
                    ->date('Y-m-d')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('used_count')
                    ->label(__('dashboard.coupon.used_count'))
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('total_usage_limit')
                    ->label(__('dashboard.coupon.total_usage_limit'))
                    ->formatStateUsing(fn ($state) => $state ?? __('dashboard.coupon.unlimited'))
                    ->toggleable(),

                BadgeColumn::make('is_active')
                    ->label(__('dashboard.coupon.status'))
                    ->formatStateUsing(fn ($state) => $state 
                        ? __('dashboard.coupon.active') 
                        : __('dashboard.coupon.inactive'))
                    ->colors([
                        'success' => true,
                        'danger' => false,
                    ]),

                TextColumn::make('created_at')
                    ->label(__('dashboard.coupon.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('dashboard.coupon.type'))
                    ->options([
                        Coupon::TYPE_PERCENTAGE => __('dashboard.coupon.type_percentage'),
                        Coupon::TYPE_FIXED_AMOUNT => __('dashboard.coupon.type_fixed'),
                    ]),

                TernaryFilter::make('is_active')
                    ->label(__('dashboard.coupon.status'))
                    ->placeholder(__('dashboard.coupon.all'))
                    ->trueLabel(__('dashboard.coupon.active'))
                    ->falseLabel(__('dashboard.coupon.inactive')),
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
