<?php

namespace Tests\Feature\Web;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticlesApiTest extends TestCase
{
    use RefreshDatabase;

    private ArticleCategory $news;

    private ArticleCategory $tutorials;

    protected function setUp(): void
    {
        parent::setUp();

        $this->news = ArticleCategory::create(['name' => ['ar' => 'أخبار', 'en' => 'News'], 'slug' => 'news']);
        $this->tutorials = ArticleCategory::create(['name' => ['ar' => 'شروحات', 'en' => 'Tutorials'], 'slug' => 'tutorials', 'order' => 1]);
    }

    public function test_lists_published_articles_with_pagination(): void
    {
        $this->article('one');
        $this->article('two');
        $this->article('hidden', ['is_active' => false]);
        $this->article('trashed')->delete();
        $this->article('scheduled', ['published_at' => now()->addDay()]);

        $response = $this->getJson('/api/v1/web/articles?per_page=1');

        $response->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('pagination.total', 2)
            ->assertJsonPath('pagination.last_page', 2)
            ->assertJsonCount(1, 'data');
    }

    public function test_filters_by_category(): void
    {
        $this->article('in-news');
        $this->article('in-tutorials', ['article_category_id' => $this->tutorials->id]);

        $this->getJson('/api/v1/web/articles?category=tutorials')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'in-tutorials');
    }

    public function test_filters_by_language(): void
    {
        $this->article('arabic', ['lang' => LangEnum::ARABIC->value, 'title' => ['ar' => 'عنوان']]);
        $this->article('english', ['lang' => LangEnum::ENGLISH->value, 'title' => ['en' => 'Title']]);

        $this->getJson('/api/v1/web/articles?lang='.LangEnum::ENGLISH->value)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'english');
    }

    public function test_rejects_unknown_language(): void
    {
        $this->getJson('/api/v1/web/articles?lang=9')->assertStatus(422);
    }

    public function test_search_matches_title_and_excerpt(): void
    {
        $this->article('by-title', ['title' => ['en' => 'Learning React hooks']]);
        $this->article('by-excerpt', ['excerpt' => ['en' => 'A deep dive into react server components']]);
        $this->article('no-match', ['title' => ['en' => 'Laravel queues']]);

        $slugs = collect($this->getJson('/api/v1/web/articles?search=react')->assertOk()->json('data'))->pluck('slug');

        $this->assertEqualsCanonicalizing(['by-title', 'by-excerpt'], $slugs->all());
    }

    public function test_search_treats_wildcards_literally(): void
    {
        $this->article('plain', ['title' => ['en' => 'Plain title']]);

        $this->getJson('/api/v1/web/articles?search=%25')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_categories_only_include_sections_with_published_articles(): void
    {
        $this->article('only-news');

        $this->getJson('/api/v1/web/article-categories')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'news');
    }

    public function test_show_returns_article_body(): void
    {
        $this->article('readable', ['body' => ['en' => "## Heading\n\nText"]]);

        $this->getJson('/api/v1/web/articles/readable')
            ->assertOk()
            ->assertJsonPath('data.slug', 'readable')
            ->assertJsonPath('data.body', "## Heading\n\nText");
    }

    public function test_show_hides_hidden_articles(): void
    {
        $this->article('secret', ['is_active' => false]);

        $this->getJson('/api/v1/web/articles/secret')->assertNotFound();
    }

    private function article(string $slug, array $overrides = []): Article
    {
        return Article::create([
            'title' => ['en' => ucfirst($slug)],
            'excerpt' => ['en' => 'Summary'],
            'slug' => $slug,
            'article_category_id' => $this->news->id,
            'source' => ArticleSourceEnum::MANUAL->value,
            'lang' => LangEnum::ENGLISH->value,
            'published_at' => now()->subHour(),
            ...$overrides,
        ]);
    }
}
