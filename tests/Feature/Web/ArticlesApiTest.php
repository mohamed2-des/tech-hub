<?php

namespace Tests\Feature\Web;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\User\User;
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

    public function test_popular_sort_orders_by_likes_then_comments(): void
    {
        $quiet = $this->article('quiet');
        $liked = $this->article('liked', ['published_at' => now()->subDays(3)]);
        $discussed = $this->article('discussed', ['published_at' => now()->subDays(2)]);
        $readers = User::factory()->count(2)->create();
        $liked->likers()->attach($readers->pluck('id'));
        $discussed->likers()->attach($readers->first()->id);
        $discussed->comments()->create(['user_id' => $readers->first()->id, 'body' => 'Nice']);

        $this->getJson('/api/v1/web/articles?sort=popular')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'liked')
            ->assertJsonPath('data.1.slug', 'discussed')
            ->assertJsonPath('data.2.slug', $quiet->slug);

        $this->getJson('/api/v1/web/articles?sort=random')->assertStatus(422);
    }

    public function test_list_rows_carry_the_readers_own_state_only_when_signed_in(): void
    {
        $liked = $this->article('liked');
        $saved = $this->article('saved', ['published_at' => now()->subDay()]);
        $reader = User::factory()->create();
        $liked->likers()->attach($reader->id);
        $saved->savers()->attach($reader->id);
        $liked->likers()->attach(User::factory()->create()->id); // someone else's like

        $this->getJson('/api/v1/web/articles')->assertOk()->assertJsonPath('data.0.viewer', null);

        $token = $reader->createToken('web')->plainTextToken;
        $this->withToken($token)->getJson('/api/v1/web/articles')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'liked')
            ->assertJsonPath('data.0.viewer', ['liked' => true, 'bookmarked' => false])
            ->assertJsonPath('data.0.likes_count', 2)
            ->assertJsonPath('data.1.viewer', ['liked' => false, 'bookmarked' => true]);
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

    public function test_for_you_returns_only_the_readers_followed_categories(): void
    {
        $reader = User::factory()->create();
        $reader->interests()->sync([$this->tutorials->id]);
        $this->article('news-item');
        $this->article('tutorial', ['article_category_id' => $this->tutorials->id]);
        $this->article('hidden-tutorial', ['article_category_id' => $this->tutorials->id, 'is_active' => false]);
        $this->article('trashed-tutorial', ['article_category_id' => $this->tutorials->id])->delete();

        $this->actingAs($reader)->getJson('/api/v1/web/articles/for-you')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'tutorial')
            ->assertJsonPath('pagination.total', 1);
    }

    public function test_for_you_applies_the_language_filter(): void
    {
        $reader = User::factory()->create();
        $reader->interests()->sync([$this->news->id]);
        $this->article('arabic', ['lang' => LangEnum::ARABIC->value, 'title' => ['ar' => 'عنوان']]);
        $this->article('english');

        $this->actingAs($reader)->getJson('/api/v1/web/articles/for-you?lang='.LangEnum::ARABIC->value)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'arabic');
    }

    public function test_for_you_is_empty_without_interests_and_needs_sign_in(): void
    {
        $this->article('anything');

        $this->actingAs(User::factory()->create())->getJson('/api/v1/web/articles/for-you')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->app['auth']->forgetGuards();
        $this->getJson('/api/v1/web/articles/for-you')->assertStatus(401);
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
