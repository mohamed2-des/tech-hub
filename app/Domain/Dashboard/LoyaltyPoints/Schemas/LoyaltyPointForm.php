<?php

namespace App\Domain\Dashboard\LoyaltyPoints\Schemas;

use App\Models\LoyaltyPoint\LoyaltyPoint;
use App\Models\User\User;
use App\Models\Order\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class LoyaltyPointForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.loyalty_point.points_info'))
                    ->schema([
                        Select::make('user_id')
                            ->label(__('dashboard.loyalty_point.user'))
                            ->relationship('user', 'name', function (Builder $query) {
                                return $query->whereNotNull('name')
                                    ->whereHas('roles', function ($query) {
                                        $query->where('name', 'client');
                                    });
                            })
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                            ->searchable(['name', 'email'])
                            ->preload()
                            ->required(),

                        Select::make('pointable_id')
                            ->label(__('dashboard.loyalty_point.order_number'))
                            ->options(function () {
                                // return Order::query()
                                //     ->whereNotNull('id')
                                //     ->orderBy('created_at', 'desc')
                                //     ->limit(1000)
                                //     ->get()
                                //     ->mapWithKeys(fn ($order) => [$order->id => '#' . $order->id])
                                //     ->toArray();
                            })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText(__('dashboard.loyalty_point.order_number_help'))
                            
                            ->getOptionLabelUsing(fn ($value): string =>
                                '#' . ($value ?? '')
                            ),

                        TextInput::make('points')
                            ->label(__('dashboard.loyalty_point.points'))
                            ->helperText(__('dashboard.loyalty_point.points_help'))
                            ->required()
                            ->numeric()
                            ->minValue(1),

                        Select::make('type')
                            ->label(__('dashboard.loyalty_point.type'))
                            ->options([
                                LoyaltyPoint::TYPE_EARNING => __('dashboard.loyalty_point.type_earning'),
                            ])
                            ->required()
                            ->default(LoyaltyPoint::TYPE_EARNING)
                            ->disabled(fn ($record) => $record && $record->type === LoyaltyPoint::TYPE_REDEMPTION)
                            ->helperText(fn ($record) => $record && $record->type === LoyaltyPoint::TYPE_REDEMPTION
                                ? __('dashboard.loyalty_point.type_redemption_help')
                                : __('dashboard.loyalty_point.type_help'))
                            ->dehydrated(),

                        Textarea::make('notes')
                            ->label(__('dashboard.loyalty_point.notes'))
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
