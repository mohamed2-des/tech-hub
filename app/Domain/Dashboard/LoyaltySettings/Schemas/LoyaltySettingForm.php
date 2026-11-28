<?php

namespace App\Domain\Dashboard\LoyaltySettings\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LoyaltySettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.loyalty_setting.earning_rules'))
                    ->description(__('dashboard.loyalty_setting.earning_rules_description'))
                    ->schema([
                        TextInput::make('points_per_amount')
                            ->label(__('dashboard.loyalty_setting.points_per_amount'))
                            ->helperText(__('dashboard.loyalty_setting.points_per_amount_help'))
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(1),
                        
                        TextInput::make('amount_unit')
                            ->label(__('dashboard.loyalty_setting.amount_unit'))
                            ->helperText(__('dashboard.loyalty_setting.amount_unit_help'))
                            ->required()
                            ->numeric()
                            ->minValue(0.01)
                            ->step(0.01)
                            ->default(10),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(__('dashboard.loyalty_setting.redemption_rules'))
                    ->description(__('dashboard.loyalty_setting.redemption_rules_description'))
                    ->schema([
                        TextInput::make('points_unit')
                            ->label(__('dashboard.loyalty_setting.points_unit'))
                            ->helperText(__('dashboard.loyalty_setting.points_unit_help'))
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(100),
                        
                        TextInput::make('monery_per_points')
                            ->label(__('dashboard.loyalty_setting.money_per_points'))
                            ->helperText(__('dashboard.loyalty_setting.money_per_points_help'))
                            ->required()
                            ->numeric()
                            ->minValue(0.01)
                            ->step(0.01)
                            ->default(10),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make(__('dashboard.loyalty_setting.status_section'))
                    ->schema([
                        Toggle::make('is_active')
                            ->label(__('dashboard.loyalty_setting.is_active'))
                            ->helperText(__('dashboard.loyalty_setting.is_active_help'))
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
