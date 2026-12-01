<?php

namespace App\Domain\Dashboard\Widgets;

use App\Domain\Dashboard\Stats\Services\DashboardStatsService;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

/** New articles and new readers per day over the last 30 days. */
class ActivityChartWidget extends ChartWidget
{
    private const DAYS = 30;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    public function getHeading(): string
    {
        return __('dashboard.stats.chart_heading', ['days' => self::DAYS]);
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $trend = app(DashboardStatsService::class)->dailyTrend(self::DAYS);

        return [
            'datasets' => [
                [
                    'label' => __('dashboard.stats.chart_articles'),
                    'data' => $trend['articles'],
                    'borderColor' => '#1a8917',
                    'backgroundColor' => 'rgba(26, 137, 23, 0.08)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => __('dashboard.stats.chart_readers'),
                    'data' => $trend['readers'],
                    'borderColor' => '#191919',
                    'backgroundColor' => 'transparent',
                    'tension' => 0.3,
                ],
            ],
            'labels' => array_map(
                fn (string $date) => Carbon::parse($date)->locale(app()->getLocale())->translatedFormat('j M'),
                $trend['dates'],
            ),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
            'plugins' => ['legend' => ['position' => 'bottom']],
        ];
    }
}
