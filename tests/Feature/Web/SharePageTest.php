<?php

namespace Tests\Feature\Web;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SharePageTest extends TestCase
{
    use RefreshDatabase;

    private function article(array $overrides = []): Article
    {
        $category = ArticleCategory::create(['name' => ['ar' => 'أخبار'], 'slug' => 'news']);

        return Article::create([
            'title' => ['ar' => 'مقدمة في لارافيل'],
            'excerpt' => ['ar' => 'ملخص قصير عن المقال'],
            'slug' => 'intro-laravel',
            'article_category_id' => $category->id,
            'source' => ArticleSourceEnum::RSS->value,
            'image_url' => 'https://example.test/cover.jpg',
            'lang' => LangEnum::ARABIC->value,
            'published_at' => now()->subHour(),
            ...$overrides,
        ]);
    }

    public function test_share_page_carries_open_graph_tags_and_redirects_to_the_frontend(): void
    {
        $this->article();
        $target = config('app.frontend_url').'/articles/intro-laravel';

        $this->get('/s/intro-laravel')
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('<meta property="og:title" content="مقدمة في لارافيل">', false)
            ->assertSee('<meta property="og:description" content="ملخص قصير عن المقال">', false)
            ->assertSee('<meta property="og:image" content="https://example.test/cover.jpg">', false)
            ->assertSee('<meta property="og:url" content="'.$target.'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('url='.$target, false);
    }

    public function test_unknown_or_hidden_articles_redirect_home(): void
    {
        $this->article(['is_active' => false]);
        $home = rtrim(config('app.frontend_url'), '/').'/';

        $this->get('/s/intro-laravel')->assertRedirect($home);
        $this->get('/s/does-not-exist')->assertRedirect($home);
    }
}
