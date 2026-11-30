<?php

namespace App\Domain\Dashboard\Users\Schemas;

use App\Enums\Shared\LangEnum;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.reader.basic_info'))
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(3)->schema([
                            ImageEntry::make('avatar_url')
                                ->label(__('dashboard.reader.avatar'))
                                ->circular(),
                            TextEntry::make('name')
                                ->label(__('dashboard.reader.name'))
                                ->placeholder(__('dashboard.reader.deleted')),
                            TextEntry::make('email')
                                ->label(__('dashboard.reader.email'))
                                ->copyable(),
                            TextEntry::make('email_verified_at')
                                ->label(__('dashboard.reader.verified_at'))
                                ->dateTime()
                                ->placeholder(__('dashboard.reader.not_verified')),
                            IconEntry::make('google_id')
                                ->label(__('dashboard.reader.google'))
                                ->boolean()
                                ->getStateUsing(fn ($record) => $record->google_id !== null),
                            TextEntry::make('lang')
                                ->label(__('dashboard.reader.lang'))
                                ->formatStateUsing(fn ($state) => __('dashboard.lang_options.'.LangEnum::fromValue((int) $state)->toString())),
                            IconEntry::make('is_active')
                                ->label(__('dashboard.reader.is_active'))
                                ->boolean(),
                            TextEntry::make('created_at')
                                ->label(__('dashboard.reader.joined_at'))
                                ->dateTime(),
                        ]),
                        TextEntry::make('interests.slug')
                            ->label(__('dashboard.reader.interests'))
                            ->formatStateUsing(fn ($state, $record) => $record->interests->firstWhere('slug', $state)?->getTranslation('name', app()->getLocale()))
                            ->badge()
                            ->placeholder('—'),
                    ]),
            ]);
    }
}
