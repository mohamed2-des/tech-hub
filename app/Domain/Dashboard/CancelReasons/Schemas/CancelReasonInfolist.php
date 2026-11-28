<?php

namespace App\Domain\Dashboard\CancelReasons\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CancelReasonInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.cancel_reason.basic_info'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('name.ar')
                                    ->label(__('dashboard.cancel_reason.name_ar'))
                                    ->badge()
                                    ->color('primary'),
                                TextEntry::make('name.en')
                                    ->label(__('dashboard.cancel_reason.name_en'))
                                    ->badge()
                                    ->color('info'),
                            ]),
                        TextEntry::make('is_active')
                            ->label(__('dashboard.cancel_reason.status'))
                            ->formatStateUsing(fn ($state) => $state 
                                ? __('dashboard.cancel_reason.active') 
                                : __('dashboard.cancel_reason.inactive'))
                            ->badge()
                            ->color(fn ($state) => $state ? 'success' : 'danger'),
                        TextEntry::make('reservations_count')
                            ->label(__('dashboard.cancel_reason.usage_count'))
                            ->formatStateUsing(fn ($record) => $record->reservations()->count())
                            ->badge()
                            ->color('info'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}

