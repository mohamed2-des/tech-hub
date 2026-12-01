<?php

namespace App\Domain\Dashboard\Widgets;

use App\Domain\Dashboard\RssFeeds\RssFeedResource;
use App\Enums\RssFeed\RssSyncStatusEnum;
use App\Enums\Shared\LangEnum;
use App\Models\RssFeed\RssFeed;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/** Every source with its last sync: failures first, then the longest without a sync. */
class RssFeedsHealthWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading(__('dashboard.stats.feeds_heading'))
            ->query(fn (): Builder => RssFeed::query()
                ->with('category')
                ->orderByRaw('CASE WHEN last_sync_status = ? THEN 0 ELSE 1 END', [RssSyncStatusEnum::FAILED->value])
                ->orderByRaw('last_fetched_at IS NOT NULL')
                ->orderBy('last_fetched_at'))
            ->columns([
                TextColumn::make('name')
                    ->label(__('dashboard.rss_feeds.name'))
                    ->weight('bold'),
                TextColumn::make('category.slug')
                    ->label(__('dashboard.rss_feeds.category'))
                    ->formatStateUsing(fn ($record) => $record->category?->getTranslation('name', app()->getLocale()))
                    ->badge(),
                TextColumn::make('lang')
                    ->label(__('dashboard.rss_feeds.lang'))
                    ->formatStateUsing(fn ($state) => __('dashboard.lang_options.'.LangEnum::fromValue((int) $state)->toString()))
                    ->badge()
                    ->color('gray'),
                IconColumn::make('is_active')
                    ->label(__('dashboard.rss_feeds.is_active'))
                    ->boolean(),
                TextColumn::make('last_fetched_at')
                    ->label(__('dashboard.rss_feeds.last_fetched_at'))
                    ->since()
                    ->placeholder('—'),
                TextColumn::make('last_sync_status')
                    ->label(__('dashboard.rss_feeds.last_sync_status'))
                    ->formatStateUsing(fn ($state) => RssSyncStatusEnum::fromValue((int) $state)->label())
                    ->badge()
                    ->color(fn ($state) => (int) $state === RssSyncStatusEnum::SUCCESS->value ? 'success' : 'danger')
                    ->tooltip(fn ($record) => $record->last_sync_error)
                    ->placeholder(__('dashboard.rss_feeds.never_synced')),
                TextColumn::make('last_imported_count')
                    ->label(__('dashboard.rss_feeds.last_imported_count'))
                    ->numeric()
                    ->placeholder('—'),
            ])
            ->recordUrl(fn (RssFeed $record) => RssFeedResource::getUrl('edit', ['record' => $record]))
            ->paginated([10, 25])
            ->defaultPaginationPageOption(10)
            ->emptyStateHeading(__('dashboard.stats.feeds_empty'));
    }
}
