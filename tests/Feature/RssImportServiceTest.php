<?php

namespace Tests\Feature;

use App\Domain\Web\Articles\Services\V1\RssImportService;
use App\Enums\RssFeed\RssSyncStatusEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\RssFeed\RssFeed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class RssImportServiceTest extends TestCase
{
    use RefreshDatabase;

    private const FEED_URL = 'https://example.test/feed.xml';

    private const RSS = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0"><channel><title>Example</title>
  <item><title>First post</title><link>https://example.test/first</link><description>Hello</description><pubDate>Mon, 30 Nov 2026 10:00:00 GMT</pubDate></item>
  <item><title>Second post</title><link>https://example.test/second</link><description>World</description><pubDate>Mon, 30 Nov 2026 11:00:00 GMT</pubDate></item>
</channel></rss>
XML;

    protected function setUp(): void
    {
        parent::setUp();
        // Article pages are fetched for covers; anything not faked must not reach the network
        Http::preventStrayRequests();
    }

    public function test_cover_declared_in_the_feed_wins_without_fetching_the_page(): void
    {
        $rss = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:media="http://search.yahoo.com/mrss/"><channel><title>Example</title>
  <item><title>Grouped</title><link>https://example.test/grouped</link><description>Hi</description>
    <media:group><media:content url="https://cdn.example.test/grouped.jpg" medium="image"/></media:group></item>
</channel></rss>
XML;
        Http::fake([self::FEED_URL => Http::response($rss)]);

        app(RssImportService::class)->import($this->makeFeed());

        $this->assertSame('https://cdn.example.test/grouped.jpg', Article::firstOrFail()->image_url);
        Http::assertSentCount(1);
    }

    public function test_cover_falls_back_to_the_page_open_graph_image(): void
    {
        Http::fake([
            self::FEED_URL => Http::response(self::RSS),
            'https://example.test/first' => Http::response('<html><head><meta content="/img/first.png" property="og:image"></head></html>'),
            'https://example.test/second' => Http::response('<html><head><meta name="twitter:image" content="https://cdn.example.test/second.png"></head></html>'),
        ]);

        app(RssImportService::class)->import($this->makeFeed());

        $this->assertSame('https://example.test/img/first.png', Article::where('source_url', 'https://example.test/first')->value('image_url'));
        $this->assertSame('https://cdn.example.test/second.png', Article::where('source_url', 'https://example.test/second')->value('image_url'));
    }

    public function test_cover_falls_back_to_the_first_real_picture_in_the_item(): void
    {
        $rss = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0"><channel><title>Example</title>
  <item><title>Inline</title><link>https://example.test/inline</link>
    <description>&lt;img src="https://t.example.test/pixel.gif" width="1" height="1"&gt;&lt;p&gt;Text&lt;/p&gt;&lt;img alt="x" src="https://cdn.example.test/inline.jpg"&gt;</description></item>
</channel></rss>
XML;
        Http::fake([
            self::FEED_URL => Http::response($rss),
            'https://example.test/inline' => Http::response('<html><head><title>No image</title></head></html>'),
        ]);

        app(RssImportService::class)->import($this->makeFeed());

        $article = Article::firstOrFail();
        $this->assertSame('https://cdn.example.test/inline.jpg', $article->image_url);
        $this->assertSame('Text', $article->getTranslation('excerpt', 'en'));
    }

    public function test_item_without_any_image_is_still_imported(): void
    {
        Http::fake([
            self::FEED_URL => Http::response(self::RSS),
            'https://example.test/*' => Http::response('', 500),
        ]);

        $created = app(RssImportService::class)->import($this->makeFeed());

        $this->assertSame(2, $created);
        $this->assertSame(0, Article::whereNotNull('image_url')->count());
    }

    public function test_fetch_covers_command_fills_imported_articles_without_a_cover(): void
    {
        Http::fake([
            self::FEED_URL => Http::response(self::RSS),
            'https://example.test/first' => Http::sequence()
                ->push('', 500) // during the import: no cover found
                ->push('<meta property="og:image" content="https://cdn.example.test/first.png">'),
            'https://example.test/second' => Http::response('', 500),
        ]);
        app(RssImportService::class)->import($this->makeFeed());

        $this->artisan('articles:fetch-covers')
            ->expectsOutput('Checked 2 article(s), found 1 cover(s).')
            ->assertSuccessful();

        $this->assertSame('https://cdn.example.test/first.png', Article::where('source_url', 'https://example.test/first')->value('image_url'));
        $this->assertNull(Article::where('source_url', 'https://example.test/second')->value('image_url'));
    }

    public function test_successful_import_records_status_and_count(): void
    {
        Http::fake([self::FEED_URL => Http::response(self::RSS)]);
        $feed = $this->makeFeed();

        $created = app(RssImportService::class)->import($feed);

        $this->assertSame(2, $created);
        $feed->refresh();
        $this->assertSame(RssSyncStatusEnum::SUCCESS->value, $feed->last_sync_status);
        $this->assertSame(2, $feed->last_imported_count);
        $this->assertNull($feed->last_sync_error);
        $this->assertNotNull($feed->last_fetched_at);
    }

    public function test_soft_deleted_article_is_not_imported_again(): void
    {
        Http::fake([self::FEED_URL => Http::response(self::RSS)]);
        $feed = $this->makeFeed();
        $service = app(RssImportService::class);

        $service->import($feed);
        Article::where('source_url', 'https://example.test/first')->firstOrFail()->delete();

        $created = $service->import($feed);

        $this->assertSame(0, $created);
        $this->assertSame(1, Article::count());
        $this->assertSame(2, Article::withTrashed()->count());
    }

    public function test_failed_import_records_status_and_error(): void
    {
        Http::fake([self::FEED_URL => Http::response('not a feed')]);
        $feed = $this->makeFeed();

        try {
            app(RssImportService::class)->import($feed);
            $this->fail('Expected the import to throw.');
        } catch (RuntimeException) {
            // expected
        }

        $feed->refresh();
        $this->assertSame(RssSyncStatusEnum::FAILED->value, $feed->last_sync_status);
        $this->assertNotEmpty($feed->last_sync_error);
        $this->assertNotNull($feed->last_fetched_at);
    }

    private function makeFeed(): RssFeed
    {
        $category = ArticleCategory::create([
            'name' => ['ar' => 'برمجة', 'en' => 'Programming'],
            'slug' => 'programming',
        ]);

        return RssFeed::create([
            'name' => 'Example',
            'url' => self::FEED_URL,
            'article_category_id' => $category->id,
            'lang' => LangEnum::ENGLISH->value,
            'is_active' => true,
        ]);
    }
}
