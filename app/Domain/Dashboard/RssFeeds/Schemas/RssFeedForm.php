<?php

namespace App\Domain\Dashboard\RssFeeds\Schemas;

use App\Enums\Shared\LangEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RssFeedForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label(__('dashboard.rss_feeds.name'))
                                ->required()
                                ->maxLength(255),
                            TextInput::make('url')
                                ->label(__('dashboard.rss_feeds.url'))
                                ->required()
                                ->url()
                                ->maxLength(700)
                                ->unique(ignoreRecord: true),
                        ]),
                        Grid::make(3)->schema([
                            Select::make('article_category_id')
                                ->label(__('dashboard.rss_feeds.category'))
                                ->relationship('category', 'slug')
                                ->getOptionLabelFromRecordUsing(fn ($record) => $record->getTranslation('name', app()->getLocale()))
                                ->preload()
                                // Every imported article needs a category for filtering and the "For you" feed
                                ->required(),
                            Select::make('lang')
                                ->label(__('dashboard.rss_feeds.lang'))
                                ->options([
                                    LangEnum::ARABIC->value => __('dashboard.lang_options.ar'),
                                    LangEnum::ENGLISH->value => __('dashboard.lang_options.en'),
                                ])
                                ->default(LangEnum::ENGLISH->value)
                                ->required(),
                            Toggle::make('is_active')
                                ->label(__('dashboard.rss_feeds.is_active'))
                                ->default(true)
                                ->inline(false),
                        ]),
                    ]),
            ]);
    }
}
