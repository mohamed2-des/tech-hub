<?php

namespace App\Domain\Dashboard\Widgets;

use App\Models\User\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Reader numbers for now; the full dashboard metrics come with step 9. */
class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $thisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();
        $lastMonth = User::whereBetween('created_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])->count();

        return [
            Stat::make(__('dashboard.reader.stats_total'), User::count()),
            Stat::make(__('dashboard.reader.stats_new_this_month'), $thisMonth)
                ->description(__('dashboard.reader.stats_last_month', ['count' => $lastMonth])),
            Stat::make(__('dashboard.reader.stats_verified'), User::whereNotNull('email_verified_at')->count()),
        ];
    }
}
