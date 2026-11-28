<?php

namespace App\Domain\Dashboard\Widgets;

use App\Enums\User\RoleEnum;
use App\Models\User\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Get current month dates
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Get previous month dates for growth calculation
        $startOfPreviousMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfPreviousMonth = Carbon::now()->subMonth()->endOfMonth();

        // Users (Clients) Growth
        $currentMonthClients = User::where('type', RoleEnum::CLIENT->value)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();
        $previousMonthClients = User::where('type', RoleEnum::CLIENT->value)
            ->whereBetween('created_at', [$startOfPreviousMonth, $endOfPreviousMonth])
            ->count();
        $clientsGrowth = $this->calculateGrowth($currentMonthClients, $previousMonthClients);
        $totalClients = User::where('type', RoleEnum::CLIENT->value)->count();





       


        return [
            Stat::make('Total Clients', $totalClients),
            Stat::make('Clients Growth', $clientsGrowth),
   
        ];
    }

    /**
     * Calculate growth percentage
     */
    private function calculateGrowth(int $current, int $previous): int
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return (int) round((($current - $previous) / $previous) * 100);
    }

    /**
     * Get monthly trend data for charts (last 7 days)
     */
    private function getMonthlyTrend(string $model): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = $model::whereDate('created_at', $date->toDateString())->count();
            $data[] = $count;
        }
        return $data;
    }

    /**
     * Get monthly user trend data for charts (last 7 days)
     */
    private function getMonthlyUserTrend(int $type): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = User::where('type', $type)
                ->whereDate('created_at', $date->toDateString())
                ->count();
            $data[] = $count;
        }
        return $data;
    }
}
