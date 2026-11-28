<?php

namespace App\Domain\Dashboard\ContactUs\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;

class ContactUsInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.contact_us.basic_info'))
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('name')
                                    ->label(__('dashboard.contact_us.name'))
                                    ->size('lg')
                                    ->weight('bold'),

                                TextEntry::make('email')
                                    ->label(__('dashboard.contact_us.email'))
                                    ->copyable()
                                    ->copyMessage('Email copied!'),

                                TextEntry::make('phone')
                                    ->label(__('dashboard.contact_us.phone'))
                                    ->copyable()
                                    ->copyMessage('Phone copied!'),

                                TextEntry::make('subject')
                                    ->label(__('dashboard.contact_us.subject'))
                                    ->badge()
                                    ->color('info'),
                            ]),
                    ])
                    ->columns(2),

                Section::make(__('dashboard.contact_us.message_section'))
                    ->schema([
                        TextEntry::make('message')
                            ->label(__('dashboard.contact_us.message'))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make(__('dashboard.contact_us.meta_info'))
                    ->schema([
                        IconEntry::make('is_read')
                            ->label(__('dashboard.contact_us.is_read'))
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),

                        TextEntry::make('created_at')
                            ->label(__('dashboard.contact_us.created_at'))
                            ->dateTime()
                            ->badge()
                            ->color('gray'),
                    ])
                    ->columns(2),
            ]);
    }
}

