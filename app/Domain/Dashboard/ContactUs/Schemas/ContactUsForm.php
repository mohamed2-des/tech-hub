<?php

namespace App\Domain\Dashboard\ContactUs\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;

class ContactUsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.contact_us.basic_info'))
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label(__('dashboard.contact_us.name'))
                                    ->required()
                                    ->maxLength(255)
                                    ->disabled(),

                                TextInput::make('email')
                                    ->label(__('dashboard.contact_us.email'))
                                    ->email()
                                    ->maxLength(255)
                                    ->disabled(),

                                TextInput::make('phone')
                                    ->label(__('dashboard.contact_us.phone'))
                                    ->maxLength(20)
                                    ->disabled(),

                                TextInput::make('subject')
                                    ->label(__('dashboard.contact_us.subject'))
                                    ->maxLength(255)
                                    ->disabled(),
                            ]),
                    ]),

                Section::make(__('dashboard.contact_us.message_section'))
                    ->schema([
                        Textarea::make('message')
                            ->label(__('dashboard.contact_us.message'))
                            ->rows(5)
                            ->disabled()
                            ->columnSpanFull(),
                    ]),

                Section::make(__('dashboard.contact_us.settings'))
                    ->schema([
                        Toggle::make('is_read')
                            ->label(__('dashboard.contact_us.is_read'))
                            ->default(false)
                            ->onIcon('heroicon-m-check')
                            ->offIcon('heroicon-m-x-mark')
                            ->onColor('success')
                            ->offColor('danger')
                            ->inline(false),
                    ]),
            ]);
    }
}

