<?php

namespace App\Domain\Dashboard\Widgets;

use App\Domain\Dashboard\Stats\Services\DashboardStatsService;
use Carbon\Carbon;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

/** New articles and new readers per day over the last 30 days. */
class ActivityChartWidget extends ChartWidget
{
    private const DAYS = 30;

    /** One pair for both modes: each is at least 3:1 on the light card and on the dark one */
    private const ARTICLES_COLOR = '#2f7bf0';

    private const READERS_COLOR = '#cc7722';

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
                    'borderColor' => self::ARTICLES_COLOR,
                    'backgroundColor' => 'rgba(47, 123, 240, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => __('dashboard.stats.chart_readers'),
                    'data' => $trend['readers'],
                    'borderColor' => self::READERS_COLOR,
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

    /**
     * Chart.js gives axis and legend text its own grey Helvetica whatever the page uses, so each
     * one is pointed at the panel's font and at the text colour Filament sets for the current mode.
     */
    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
            (() => {
                const color = ({ chart }) => chart.options.color
                const font = ({ chart }) => ({ family: chart.options.font.family, size: 12 })

                return {
                    scales: {
                        x: { ticks: { color, font, maxRotation: 0, autoSkipPadding: 16 } },
                        y: { beginAtZero: true, ticks: { color, font, precision: 0 } },
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { font, usePointStyle: true, pointStyle: 'line' } },
                    },
                }
            })()
            JS);
    }
}
