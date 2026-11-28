<?php


namespace App\Domain\Dashboard\Coupons\Schemas;

use App\Models\Coupon\Coupon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.coupon.basic_info'))
                    ->schema([


                        TextInput::make('name')
                            ->label(__('dashboard.coupon.name'))
                            ->required()
                            ->maxLength(255),
                            TextInput::make('code')
                            ->label(__('dashboard.coupon.code'))
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->alphaNum()
                            ->helperText(__('dashboard.coupon.code_help')),

                        Select::make('type')
                            ->label(__('dashboard.coupon.type'))
                            ->required()
                            ->options([
                                Coupon::TYPE_PERCENTAGE => __('dashboard.coupon.type_percentage'),
                                Coupon::TYPE_FIXED_AMOUNT => __('dashboard.coupon.type_fixed'),
                            ])
                            ->default(Coupon::TYPE_PERCENTAGE)
                            ->reactive()
                            ->native(false),

                        TextInput::make('amount')
                            ->label(fn ($get) => $get('type') == Coupon::TYPE_PERCENTAGE
                                ? __('dashboard.coupon.percentage_amount')
                                : __('dashboard.coupon.fixed_amount'))
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(fn ($get) => $get('type') == Coupon::TYPE_PERCENTAGE ? 100 : null)
                            ->suffix(fn ($get) => $get('type') == Coupon::TYPE_PERCENTAGE ? '%' : null)
                            ->helperText(fn ($get) => $get('type') == Coupon::TYPE_PERCENTAGE
                                ? __('dashboard.coupon.percentage_help')
                                : __('dashboard.coupon.fixed_help')),

                        TextInput::make('max_discount_amount')
                            ->label(__('dashboard.coupon.max_discount'))
                            ->numeric()
                            ->minValue(0)
                            ->visible(fn ($get) => $get('type') == Coupon::TYPE_PERCENTAGE)
                            ->helperText(__('dashboard.coupon.max_discount_help')),

                        Toggle::make('is_active')
                            ->label(__('dashboard.coupon.is_active'))
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(__('dashboard.coupon.validity_period'))
                    ->schema([
                        DatePicker::make('start_date')
                            ->label(__('dashboard.coupon.start_date'))
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->helperText(__('dashboard.coupon.start_date_help')),

                        DatePicker::make('end_date')
                            ->label(__('dashboard.coupon.end_date'))
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->after('start_date')
                            ->helperText(__('dashboard.coupon.end_date_help')),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(__('dashboard.coupon.usage_limits'))
                    ->schema([
                        TextInput::make('total_usage_limit')
                            ->label(__('dashboard.coupon.total_usage_limit'))
                            ->numeric()
                            ->minValue(1)
                            ->helperText(__('dashboard.coupon.total_usage_limit_help')),

                        TextInput::make('usage_limit_per_user')
                            ->label(__('dashboard.coupon.usage_limit_per_user'))
                            ->numeric()
                            ->minValue(1)
                            ->helperText(__('dashboard.coupon.usage_limit_per_user_help')),

                        TextInput::make('used_count')
                            ->label(__('dashboard.coupon.used_count'))
                            ->numeric()
                            ->default(0)
                            // ->disabled()
                            ->dehydrated(false)
                            ->visible(fn ($record) => $record !== null),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
