<?php

namespace App\Domain\Dashboard\Stats\Services;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Enums\RssFeed\RssSyncStatusEnum;
use App\Models\Article\Article;
use App\Models\CommentReport\CommentReport;
use App\Models\RssFeed\RssFeed;
use App\Models\User\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

/**
 * Numbers behind the admin dashboard widgets. Widgets only format what this returns.
 *
 * "Active reader" = an active (not suspended) reader whose Sanctum token was used in the last
 * ACTIVE_DAYS days (personal_access_tokens.last_used_at); several devices count once.
 */
class DashboardStatsService
{
    public const ACTIVE_DAYS = 7;

    /**
     * @return array{total: int, active: int, verified: int, new_this_month: int, new_last_month: int}
     */
    public function readers(): array
    {
        $lastMonth = now()->subMonthNoOverflow();

        return [
            'total' => User::count(),
            'active' => User::where('is_active', true)
                ->whereHas('tokens', fn (Builder $q) => $q->where('last_used_at', '>=', now()->subDays(self::ACTIVE_DAYS)))
                ->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'new_this_month' => User::where('created_at', '>=', now()->startOfMonth())->count(),
            'new_last_month' => User::whereBetween('created_at', [$lastMonth->copy()->startOfMonth(), $lastMonth->copy()->endOfMonth()])->count(),
        ];
    }

    /**
     * Articles count by created_at: an RSS item imported today may carry an older published_at.
     *
     * @return array{today: int, today_rss: int, today_manual: int, visible: int, pending_reports: int, failing_feeds: int}
     */
    public function content(): array
    {
        $today = Article::where('created_at', '>=', now()->startOfDay());

        return [
            'today' => (clone $today)->count(),
            'today_rss' => (clone $today)->where('source', ArticleSourceEnum::RSS->value)->count(),
            'today_manual' => (clone $today)->where('source', ArticleSourceEnum::MANUAL->value)->count(),
            'visible' => Article::where('is_active', true)->count(),
            'pending_reports' => CommentReport::where('status', CommentReportStatusEnum::PENDING->value)->count(),
            'failing_feeds' => RssFeed::where('is_active', true)->where('last_sync_status', RssSyncStatusEnum::FAILED->value)->count(),
        ];
    }

    /**
     * New articles and new readers per day, oldest first, one entry per day (zeros filled in).
     *
     * @return array{dates: list<string>, articles: list<int>, readers: list<int>}
     */
    public function dailyTrend(int $days = 30): array
    {
        $start = CarbonImmutable::now()->startOfDay()->subDays($days - 1);
        $articles = $this->countPerDay(Article::query(), $start);
        $readers = $this->countPerDay(User::query(), $start);

        $result = ['dates' => [], 'articles' => [], 'readers' => []];
        for ($i = 0; $i < $days; $i++) {
            $date = $start->addDays($i)->toDateString();
            $result['dates'][] = $date;
            $result['articles'][] = $articles[$date] ?? 0;
            $result['readers'][] = $readers[$date] ?? 0;
        }

        return $result;
    }

    /** @return array<string, int> date (Y-m-d) => count */
    private function countPerDay(Builder $query, CarbonImmutable $start): array
    {
        return $query
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day')
            ->map(fn ($total) => (int) $total)
            ->all();
    }
}
