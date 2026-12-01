<?php

namespace App\Domain\Dashboard\Widgets;

use App\Domain\Dashboard\CommentReports\CommentReportResource;
use App\Domain\Dashboard\RssFeeds\RssFeedResource;
use App\Domain\Dashboard\Stats\Services\DashboardStatsService;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Enums\RssFeed\RssSyncStatusEnum;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

/** Headline numbers: readers, activity, today's articles and what needs an admin's attention. */
class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $service = app(DashboardStatsService::class);
        $readers = $service->readers();
        $content = $service->content();
        $activeShare = $readers['total'] > 0 ? (int) round($readers['active'] / $readers['total'] * 100) : 0;

        return [
            Stat::make(__('dashboard.stats.readers'), Number::format($readers['total']))
                ->description(__('dashboard.stats.verified', ['count' => Number::format($readers['verified'])]))
                ->icon('heroicon-o-users'),
            Stat::make(__('dashboard.stats.active', ['days' => DashboardStatsService::ACTIVE_DAYS]), Number::format($readers['active']))
                ->description(__('dashboard.stats.active_share', ['percent' => $activeShare]))
                ->icon('heroicon-o-bolt'),
            Stat::make(__('dashboard.stats.new_this_month'), Number::format($readers['new_this_month']))
                ->description(__('dashboard.stats.last_month', ['count' => Number::format($readers['new_last_month'])]))
                ->icon('heroicon-o-user-plus'),
            Stat::make(__('dashboard.stats.articles_today'), Number::format($content['today']))
                ->description(__('dashboard.stats.articles_today_split', [
                    'rss' => Number::format($content['today_rss']),
                    'manual' => Number::format($content['today_manual']),
                ]))
                ->icon('heroicon-o-newspaper'),
            Stat::make(__('dashboard.stats.pending_reports'), Number::format($content['pending_reports']))
                ->description(__('dashboard.stats.open_reports'))
                ->descriptionIcon('heroicon-m-arrow-up-left')
                ->color($content['pending_reports'] > 0 ? 'warning' : 'gray')
                ->icon('heroicon-o-flag')
                ->url(CommentReportResource::getUrl('index', ['filters' => ['status' => ['value' => CommentReportStatusEnum::PENDING->value]]])),
            Stat::make(__('dashboard.stats.failing_feeds'), Number::format($content['failing_feeds']))
                ->description(__('dashboard.stats.open_feeds'))
                ->descriptionIcon('heroicon-m-arrow-up-left')
                ->color($content['failing_feeds'] > 0 ? 'danger' : 'gray')
                ->icon('heroicon-o-rss')
                ->url(RssFeedResource::getUrl('index', ['filters' => ['last_sync_status' => ['value' => RssSyncStatusEnum::FAILED->value]]])),
        ];
    }
}
