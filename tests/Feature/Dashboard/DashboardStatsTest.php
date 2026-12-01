<?php

namespace Tests\Feature\Dashboard;

use App\Domain\Dashboard\Stats\Services\DashboardStatsService;
use App\Domain\Dashboard\Widgets\ActivityChartWidget;
use App\Domain\Dashboard\Widgets\RssFeedsHealthWidget;
use App\Domain\Dashboard\Widgets\StatsOverviewWidget;
use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Comment\CommentReportReasonEnum;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Enums\RssFeed\RssSyncStatusEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Admin\Admin;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\Comment\Comment;
use App\Models\CommentReport\CommentReport;
use App\Models\RssFeed\RssFeed;
use App\Models\User\User;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    private ArticleCategory $category;

    private int $articleCount = 0;

    protected function setUp(): void
    {
        parent::setUp();
        $this->category = ArticleCategory::create(['name' => ['en' => 'News'], 'slug' => 'news']);
    }

    private function service(): DashboardStatsService
    {
        return app(DashboardStatsService::class);
    }

    private function article(ArticleSourceEnum $source, array $attributes = []): Article
    {
        $n = ++$this->articleCount;

        // Unguarded so tests can set created_at
        return Article::unguarded(fn () => Article::create([
            'title' => ['en' => "Story $n"], 'excerpt' => ['en' => 'x'], 'slug' => "story-$n",
            'article_category_id' => $this->category->id, 'source' => $source->value,
            'lang' => LangEnum::ENGLISH->value, 'published_at' => now()->subDays(5),
            ...($source === ArticleSourceEnum::RSS ? ['source_url' => "https://example.com/$n", 'source_name' => 'Example'] : []),
            ...$attributes,
        ]));
    }

    private function readerWithTokenUsed(?\DateTimeInterface $usedAt, array $state = []): User
    {
        $user = User::factory()->create($state);
        $user->createToken('web')->accessToken->forceFill(['last_used_at' => $usedAt])->save();

        return $user;
    }

    public function test_active_readers_used_a_token_in_the_last_seven_days(): void
    {
        $twoDevices = $this->readerWithTokenUsed(now()->subDays(3));
        $twoDevices->createToken('phone')->accessToken->forceFill(['last_used_at' => now()->subDay()])->save();
        $this->readerWithTokenUsed(now()->subDays(10));          // went quiet
        $this->readerWithTokenUsed(null);                         // signed in, never called the API since
        $this->readerWithTokenUsed(now(), ['is_active' => false]); // suspended (tokens are revoked on suspend; still excluded)
        User::factory()->create();                                // never signed in

        $readers = $this->service()->readers();

        $this->assertSame(1, $readers['active']);
        $this->assertSame(5, $readers['total']);
    }

    public function test_new_readers_this_month_and_last_month(): void
    {
        User::factory()->create(['created_at' => now()]);
        User::factory()->create(['created_at' => now()->subMonthNoOverflow()->startOfMonth()->addDay()]);
        User::factory()->unverified()->create(['created_at' => now()->subMonths(3)]);

        $readers = $this->service()->readers();

        $this->assertSame(1, $readers['new_this_month']);
        $this->assertSame(1, $readers['new_last_month']);
        $this->assertSame(2, $readers['verified']);
    }

    public function test_content_counts_articles_today_reports_and_failing_feeds(): void
    {
        // Imported today with an older published_at: still "today"
        $this->article(ArticleSourceEnum::RSS);
        $this->article(ArticleSourceEnum::RSS);
        $manual = $this->article(ArticleSourceEnum::MANUAL);
        $this->article(ArticleSourceEnum::MANUAL, ['created_at' => now()->subDays(2), 'is_active' => false]);

        $comment = Comment::create(['article_id' => $manual->id, 'user_id' => User::factory()->create()->id, 'body' => 'x']);
        foreach ([CommentReportStatusEnum::PENDING, CommentReportStatusEnum::PENDING, CommentReportStatusEnum::DISMISSED] as $status) {
            CommentReport::create([
                'comment_id' => $comment->id, 'user_id' => User::factory()->create()->id,
                'reason' => CommentReportReasonEnum::SPAM->value, 'status' => $status->value,
            ]);
        }

        $feed = ['article_category_id' => $this->category->id, 'lang' => LangEnum::ENGLISH->value];
        RssFeed::create([...$feed, 'name' => 'Broken', 'url' => 'https://a.test/rss', 'is_active' => true, 'last_sync_status' => RssSyncStatusEnum::FAILED->value]);
        RssFeed::create([...$feed, 'name' => 'Off', 'url' => 'https://b.test/rss', 'is_active' => false, 'last_sync_status' => RssSyncStatusEnum::FAILED->value]);
        RssFeed::create([...$feed, 'name' => 'Fine', 'url' => 'https://c.test/rss', 'is_active' => true, 'last_sync_status' => RssSyncStatusEnum::SUCCESS->value]);

        $content = $this->service()->content();

        $this->assertSame(3, $content['today']);
        $this->assertSame(2, $content['today_rss']);
        $this->assertSame(1, $content['today_manual']);
        $this->assertSame(3, $content['visible']);
        $this->assertSame(2, $content['pending_reports']);
        $this->assertSame(1, $content['failing_feeds']);
    }

    public function test_daily_trend_has_one_point_per_day_with_zeros_filled_in(): void
    {
        $this->article(ArticleSourceEnum::MANUAL);
        $this->article(ArticleSourceEnum::MANUAL, ['created_at' => now()->subDays(3)]);
        $this->article(ArticleSourceEnum::MANUAL, ['created_at' => now()->subDays(40)]); // outside the window
        User::factory()->create(['created_at' => now()->subDays(3)]);

        $trend = $this->service()->dailyTrend(30);

        $this->assertCount(30, $trend['dates']);
        $this->assertSame(now()->toDateString(), end($trend['dates']));
        $this->assertSame(2, array_sum($trend['articles']));
        $this->assertSame(1, $trend['articles'][29]);
        $this->assertSame(1, $trend['articles'][26]);
        $this->assertSame(1, $trend['readers'][26]);
        $this->assertSame(0, $trend['readers'][29]);
    }

    public function test_widgets_render_for_an_admin(): void
    {
        $admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('secret')]);
        $admin->assignRole(Role::create(['name' => 'super_admin', 'guard_name' => 'admin']));
        $this->actingAs($admin, 'admin');
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        RssFeed::create([
            'article_category_id' => $this->category->id, 'lang' => LangEnum::ENGLISH->value,
            'name' => 'Broken feed', 'url' => 'https://a.test/rss', 'is_active' => true,
            'last_sync_status' => RssSyncStatusEnum::FAILED->value, 'last_sync_error' => 'Timeout',
        ]);

        Livewire::test(Dashboard::class)->assertOk();
        Livewire::test(StatsOverviewWidget::class)->assertOk();
        Livewire::test(ActivityChartWidget::class)->assertOk();
        Livewire::test(RssFeedsHealthWidget::class)->assertOk()->assertSee('Broken feed');
    }
}
