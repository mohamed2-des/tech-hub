<?php

namespace App\Domain\Dashboard\CouponUsages\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CouponUsageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.coupon_usage.usage_details'))
                    ->schema([
                        TextEntry::make('id')
                            ->label(__('dashboard.coupon_usage.id')),

                        TextEntry::make('coupon.code')
                            ->label(__('dashboard.coupon_usage.coupon'))
                            ->copyable()
                            ->weight('bold'),

                        TextEntry::make('coupon.name')
                            ->label(__('dashboard.coupon_usage.coupon_name')),

                        TextEntry::make('user.name')
                            ->label(__('dashboard.coupon_usage.user')),

                        TextEntry::make('user.email')
                            ->label(__('dashboard.coupon_usage.user_email')),

                        TextEntry::make('discount_amount')
                            ->label(__('dashboard.coupon_usage.discount_amount'))
                            ->formatStateUsing(fn ($state) => number_format($state, 2))
                            ->badge()
                            ->color('success'),

                        TextEntry::make('used_at')
                            ->label(__('dashboard.coupon_usage.used_at'))
                            ->dateTime(),
                    ])
                    ->columns(2),

                Section::make(__('dashboard.coupon_usage.timestamps'))
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('dashboard.coupon_usage.created_at'))
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->label(__('dashboard.coupon_usage.updated_at'))
                            ->dateTime(),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }
}
