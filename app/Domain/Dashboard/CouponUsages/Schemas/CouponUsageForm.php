<?php

namespace App\Domain\Dashboard\CouponUsages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CouponUsageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.coupon_usage.usage_details'))
                    ->schema([
                        Select::make('coupon_id')
                            ->label(__('dashboard.coupon_usage.coupon'))
                            ->relationship('coupon', 'code')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('user_id')
                            ->label(__('dashboard.coupon_usage.user'))
                            ->relationship('user', 'name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                            ->searchable(['name', 'email'])
                            ->preload()
                            ->required(),

                        TextInput::make('discount_amount')
                            ->label(__('dashboard.coupon_usage.discount_amount'))
                            ->required()
                            ->numeric()
                            ->minValue(0),

                        DateTimePicker::make('used_at')
                            ->label(__('dashboard.coupon_usage.used_at'))
                            ->required()
                            ->default(now())
                            ->native(false),
                    ])
                    ->columns(2),
            ]);
    }
}
