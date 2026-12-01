<?php

namespace Tests\Feature\Web;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\User\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EngagementApiTest extends TestCase
{
    use RefreshDatabase;

    private ArticleCategory $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->category = ArticleCategory::create(['name' => ['en' => 'News'], 'slug' => 'news']);
    }

    public function test_like_and_unlike_are_idempotent_and_counted(): void
    {
        $this->article('story');
        $reader = User::factory()->create();

        $this->actingAs($reader)->postJson('/api/v1/web/articles/story/like')->assertOk()->assertJsonPath('data.likes_count', 1);
        $this->actingAs($reader)->postJson('/api/v1/web/articles/story/like')->assertOk()->assertJsonPath('data.likes_count', 1);
        $this->actingAs(User::factory()->create())->postJson('/api/v1/web/articles/story/like')->assertJsonPath('data.likes_count', 2);

        $this->actingAs($reader)->deleteJson('/api/v1/web/articles/story/like')
            ->assertOk()
            ->assertJsonPath('data.liked', false)
            ->assertJsonPath('data.likes_count', 1);
    }

    public function test_counts_appear_in_lists_and_viewer_flags_on_the_article(): void
    {
        $this->article('story');
        $reader = User::factory()->create();
        $this->actingAs($reader)->postJson('/api/v1/web/articles/story/like');
        $this->actingAs($reader)->postJson('/api/v1/web/articles/story/bookmark');

        $this->app['auth']->forgetGuards();
        $this->getJson('/api/v1/web/articles')->assertJsonPath('data.0.likes_count', 1)->assertJsonPath('data.0.comments_count', 0);
        $this->getJson('/api/v1/web/articles/story')->assertJsonPath('data.viewer', null);

        $token = $reader->createToken('web')->plainTextToken;
        $this->withToken($token)->getJson('/api/v1/web/articles/story')
            ->assertJsonPath('data.viewer.liked', true)
            ->assertJsonPath('data.viewer.bookmarked', true);
    }

    public function test_library_lists_saved_articles_newest_saved_first(): void
    {
        $this->article('first');
        $this->article('second');
        $this->article('hidden', ['is_active' => false]);
        $reader = User::factory()->create();

        $this->actingAs($reader)->postJson('/api/v1/web/articles/first/bookmark');
        $this->travel(1)->minutes();
        $this->actingAs($reader)->postJson('/api/v1/web/articles/second/bookmark');
        $reader->bookmarkedArticles()->attach(Article::where('slug', 'hidden')->value('id'));

        $this->actingAs($reader)->getJson('/api/v1/web/library')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'second')
            ->assertJsonPath('data.1.slug', 'first');

        $this->actingAs($reader)->deleteJson('/api/v1/web/articles/second/bookmark')->assertJsonPath('data.bookmarked', false);
        $this->actingAs($reader)->getJson('/api/v1/web/library')->assertJsonCount(1, 'data');
    }

    public function test_guests_unverified_and_suspended_readers_cannot_interact(): void
    {
        $this->article('story');

        $this->postJson('/api/v1/web/articles/story/like')->assertStatus(401);
        $this->actingAs(User::factory()->unverified()->create())->postJson('/api/v1/web/articles/story/like')->assertStatus(403);
        $this->actingAs(User::factory()->inactive()->create())->postJson('/api/v1/web/articles/story/bookmark')
            ->assertStatus(403)
            ->assertJsonPath('message', getLogicLang('auth_account_suspended'));
    }

    public function test_unknown_or_hidden_articles_cannot_be_liked(): void
    {
        $this->article('hidden', ['is_active' => false]);

        $this->actingAs(User::factory()->create())->postJson('/api/v1/web/articles/hidden/like')->assertNotFound();
        $this->actingAs(User::factory()->create())->postJson('/api/v1/web/articles/nope/like')->assertNotFound();
    }

    private function article(string $slug, array $overrides = []): Article
    {
        return Article::create([
            'title' => ['en' => ucfirst($slug)],
            'excerpt' => ['en' => 'Summary'],
            'slug' => $slug,
            'article_category_id' => $this->category->id,
            'source' => ArticleSourceEnum::MANUAL->value,
            'lang' => LangEnum::ENGLISH->value,
            'published_at' => now()->subHour(),
            ...$overrides,
        ]);
    }
}
