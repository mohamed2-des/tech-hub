<?php

namespace App\Domain\Dashboard\CancelReasons\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CancelReasonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.cancel_reason.basic_info'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name.ar')
                                    ->label(__('dashboard.cancel_reason.name_ar'))
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('name.en')
                                    ->label(__('dashboard.cancel_reason.name_en'))
                                    ->required()
                                    ->maxLength(255),
                            ]),
                        Toggle::make('is_active')
                            ->label(__('dashboard.cancel_reason.is_active'))
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}

