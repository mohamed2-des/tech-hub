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
