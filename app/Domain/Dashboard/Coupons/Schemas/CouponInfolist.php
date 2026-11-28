<?php


namespace App\Domain\Dashboard\Coupons\Schemas;

use App\Models\Coupon\Coupon;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CouponInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Header Section with Key Info
                Section::make()
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('code')
                                    ->label(__('dashboard.coupon.code'))
                                    ->copyable()
                                    ->copyMessage(__('dashboard.coupon.code_copied'))
                                    ->copyMessageDuration(1500)
                                    ->icon('heroicon-o-ticket')
                                    ->iconColor('primary')
                                    ->weight('bold')
                                    ->size('lg'),

                                TextEntry::make('type')
                                    ->label(__('dashboard.coupon.type'))
                                    ->formatStateUsing(fn ($state) => $state == Coupon::TYPE_PERCENTAGE 
                                        ? __('dashboard.coupon.type_percentage') 
                                        : __('dashboard.coupon.type_fixed'))
                                    ->badge()
                                    ->size('lg')
                                    ->color(fn ($state) => $state == Coupon::TYPE_PERCENTAGE ? 'warning' : 'success'),

                                TextEntry::make('is_active')
                                    ->label(__('dashboard.coupon.status'))
                                    ->formatStateUsing(fn ($state) => $state 
                                        ? __('dashboard.coupon.active') 
                                        : __('dashboard.coupon.inactive'))
                                    ->badge()
                                    ->size('lg')
                                    ->icon(fn ($state) => $state ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle')
                                    ->color(fn ($state) => $state ? 'success' : 'danger'),
                            ]),
                    ])
                    ->columnSpanFull(),

                // Basic Information
                Section::make(__('dashboard.coupon.basic_info'))
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        TextEntry::make('name')
                            ->label(__('dashboard.coupon.name'))
                            ->icon('heroicon-o-tag')
                            ->weight('semibold')
                            ->size('md'),

                        TextEntry::make('amount')
                            ->label(__('dashboard.coupon.discount_value'))
                            ->icon('heroicon-o-currency-dollar')
                            ->formatStateUsing(fn ($record) => $record->type == Coupon::TYPE_PERCENTAGE 
                                ? $record->amount . '%' 
                                : number_format($record->amount, 2))
                            ->badge()
                            ->color('info')
                            ->size('lg'),

                        TextEntry::make('max_discount_amount')
                            ->label(__('dashboard.coupon.max_discount'))
                            ->icon('heroicon-o-banknotes')
                            ->formatStateUsing(fn ($state) => $state ? number_format($state, 2) : __('dashboard.coupon.no_limit'))
                            ->badge()
                            ->color(fn ($state) => $state ? 'warning' : 'gray')
                            ->visible(fn ($record) => $record->type == Coupon::TYPE_PERCENTAGE),
                    ])
                    ->columns(3)
                    ->collapsible(),

                // Validity Period
                Section::make(__('dashboard.coupon.validity_period'))
                    ->icon('heroicon-o-calendar')
                    ->description(__('dashboard.coupon.validity_description'))
                    ->schema([
                        TextEntry::make('start_date')
                            ->label(__('dashboard.coupon.start_date'))
                            ->icon('heroicon-o-calendar-days')
                            ->date('d M Y')
                            ->placeholder(__('dashboard.coupon.no_start_date'))
                            ->badge()
                            ->color('success'),

                        TextEntry::make('end_date')
                            ->label(__('dashboard.coupon.end_date'))
                            ->icon('heroicon-o-calendar-days')
                            ->date('d M Y')
                            ->placeholder(__('dashboard.coupon.no_end_date'))
                            ->badge()
                            ->color('danger'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                // Usage Statistics
                Section::make(__('dashboard.coupon.usage_info'))
                    ->icon('heroicon-o-chart-bar')
                    ->description(__('dashboard.coupon.usage_description'))
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('used_count')
                                    ->label(__('dashboard.coupon.times_used'))
                                    ->icon('heroicon-o-check-badge')
                                    ->badge()
                                    ->color('info')
                                    ->size('lg')
                                    ->weight('bold'),

                                TextEntry::make('total_usage_limit')
                                    ->label(__('dashboard.coupon.total_limit'))
                                    ->icon('heroicon-o-hashtag')
                                    ->formatStateUsing(fn ($state) => $state ?? '∞')
                                    ->badge()
                                    ->color(fn ($state) => $state ? 'warning' : 'gray')
                                    ->size('lg'),

                                TextEntry::make('usage_limit_per_user')
                                    ->label(__('dashboard.coupon.per_user_limit'))
                                    ->icon('heroicon-o-user')
                                    ->formatStateUsing(fn ($state) => $state ?? '∞')
                                    ->badge()
                                    ->color(fn ($state) => $state ? 'primary' : 'gray')
                                    ->size('lg'),

                                TextEntry::make('remaining_usage')
                                    ->label(__('dashboard.coupon.remaining'))
                                    ->icon('heroicon-o-clock')
                                    ->formatStateUsing(fn ($record) => $record->remaining_usage ?? '∞')
                                    ->badge()
                                    ->color(fn ($record) => match(true) {
                                        $record->remaining_usage === null => 'gray',
                                        $record->remaining_usage > 10 => 'success',
                                        $record->remaining_usage > 5 => 'warning',
                                        default => 'danger'
                                    })
                                    ->size('lg')
                                    ->weight('bold'),
                            ]),
                    ])
                    ->collapsible(),

                // Timestamps
                Section::make(__('dashboard.coupon.timestamps'))
                    ->icon('heroicon-o-clock')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('dashboard.coupon.created_at'))
                            ->icon('heroicon-o-plus-circle')
                            ->dateTime('d M Y, H:i')
                            ->since()
                            ->badge()
                            ->color('gray'),

                        TextEntry::make('updated_at')
                            ->label(__('dashboard.coupon.updated_at'))
                            ->icon('heroicon-o-pencil-square')
                            ->dateTime('d M Y, H:i')
                            ->since()
                            ->badge()
                            ->color('gray'),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }
}
