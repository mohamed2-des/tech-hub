<?php

namespace App\Domain\Dashboard\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // basic infot ( + role)
                  Section::make(__('dashboard.user.basic_info'))
                    ->schema([
                        TextEntry::make('name')
                            ->label(__('dashboard.user.name')),

                        TextEntry::make('email')
                            ->label(__('dashboard.user.email')),
                        TextEntry::make('phone')
                            ->label(__('dashboard.user.phone')),
                         TextEntry::make('roles.name')
                            ->translateLabel()
                            ->label('dashboard.user.roles')
                            ->badge()
                            ->color('success')
                            ->icon('heroicon-o-key')
                            ->separator(',')
                            ->columnSpanFull(),

                    ]),

                    // Creation info
                    Section::make(__('dashboard.user.creation_info'))
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('dashboard.user.created_at')),
                    ]),


            ]);
    }
}
