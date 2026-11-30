<?php

namespace App\Domain\Dashboard\RssFeeds;

use App\Domain\Dashboard\RssFeeds\Pages\CreateRssFeed;
use App\Domain\Dashboard\RssFeeds\Pages\EditRssFeed;
use App\Domain\Dashboard\RssFeeds\Pages\ListRssFeeds;
use App\Domain\Dashboard\RssFeeds\Schemas\RssFeedForm;
use App\Domain\Dashboard\RssFeeds\Tables\RssFeedsTable;
use App\Models\RssFeed\RssFeed;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RssFeedResource extends Resource
{
    protected static ?string $model = RssFeed::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRss;

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.articles.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.rss_feeds.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.rss_feeds.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.rss_feeds.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return RssFeedForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RssFeedsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRssFeeds::route('/'),
            'create' => CreateRssFeed::route('/create'),
            'edit' => EditRssFeed::route('/{record}/edit'),
        ];
    }
}
