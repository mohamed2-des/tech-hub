<?php

namespace App\Domain\Dashboard\RssFeeds\Tables;

use App\Domain\Web\Articles\Services\V1\RssImportService;
use App\Enums\RssFeed\RssSyncStatusEnum;
use App\Enums\Shared\LangEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Throwable;

class RssFeedsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('category')->withCount('articles'))
            ->columns([
                TextColumn::make('name')
                    ->label(__('dashboard.rss_feeds.name'))
                    ->weight('bold')
                    ->description(fn ($record) => $record->url)
                    ->searchable(['name', 'url']),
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
                    ->boolean()
                    ->action(fn ($record) => $record->update(['is_active' => ! $record->is_active])),
                TextColumn::make('last_sync_status')
                    ->label(__('dashboard.rss_feeds.last_sync_status'))
                    ->formatStateUsing(fn ($state) => RssSyncStatusEnum::fromValue((int) $state)->label())
                    ->badge()
                    ->color(fn ($state) => (int) $state === RssSyncStatusEnum::SUCCESS->value ? 'success' : 'danger')
                    ->description(fn ($record) => $record->last_sync_error)
                    ->tooltip(fn ($record) => $record->last_sync_error)
                    ->wrap()
                    ->placeholder(__('dashboard.rss_feeds.never_synced')),
                TextColumn::make('last_imported_count')
                    ->label(__('dashboard.rss_feeds.last_imported_count'))
                    ->numeric()
                    ->placeholder('—'),
                TextColumn::make('articles_count')
                    ->label(__('dashboard.rss_feeds.articles_count'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('last_fetched_at')
                    ->label(__('dashboard.rss_feeds.last_fetched_at'))
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label(__('dashboard.rss_feeds.is_active'))->native(false),
                SelectFilter::make('lang')
                    ->label(__('dashboard.rss_feeds.lang'))
                    ->options([
                        LangEnum::ARABIC->value => __('dashboard.lang_options.ar'),
                        LangEnum::ENGLISH->value => __('dashboard.lang_options.en'),
                    ]),
                SelectFilter::make('last_sync_status')
                    ->label(__('dashboard.rss_feeds.last_sync_status'))
                    ->options([
                        RssSyncStatusEnum::SUCCESS->value => RssSyncStatusEnum::SUCCESS->label(),
                        RssSyncStatusEnum::FAILED->value => RssSyncStatusEnum::FAILED->label(),
                    ]),
            ])
            ->recordActions([
                Action::make('importNow')
                    ->label(__('dashboard.rss_feeds.import_now'))
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function ($record) {
                        try {
                            $count = app(RssImportService::class)->import($record);
                            Notification::make()->success()->title(getLogicLang('rss_import_done', ['count' => $count]))->send();
                        } catch (Throwable $e) {
                            Notification::make()->danger()->title(__('dashboard.rss_feeds.import_failed'))->body($e->getMessage())->send();
                        }
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
