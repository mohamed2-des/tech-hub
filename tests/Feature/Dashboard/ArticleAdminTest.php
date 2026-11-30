<?php

namespace Tests\Feature\Dashboard;

use App\Domain\Dashboard\ArticleCategories\Pages\ListArticleCategories;
use App\Domain\Dashboard\Articles\Pages\CreateArticle;
use App\Domain\Dashboard\Articles\Pages\EditArticle;
use App\Domain\Dashboard\Articles\Pages\ListArticles;
use App\Domain\Dashboard\RssFeeds\Pages\ListRssFeeds;
use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Admin\Admin;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ArticleAdminTest extends TestCase
{
    use RefreshDatabase;

    private ArticleCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('secret')]);
        $admin->assignRole(Role::create(['name' => 'super_admin', 'guard_name' => 'admin']));
        $this->actingAs($admin, 'admin');
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $this->category = ArticleCategory::create(['name' => ['ar' => 'برمجة', 'en' => 'Programming'], 'slug' => 'programming']);
    }

    public function test_list_pages_render(): void
    {
        Livewire::test(ListArticles::class)->assertOk();
        Livewire::test(ListRssFeeds::class)->assertOk();
        Livewire::test(ListArticleCategories::class)->assertOk();
    }

    public function test_english_article_is_created_with_english_fields_only(): void
    {
        Livewire::test(CreateArticle::class)
            ->fillForm([
                'lang' => LangEnum::ENGLISH->value,
                'title.en' => 'Intro to Laravel',
                'excerpt.en' => 'A short intro',
                'body.en' => "## Setup\n\n```php\necho 'hi';\n```\n\n".str_repeat('word ', 450),
                'slug' => 'intro-to-laravel',
                'article_category_id' => $this->category->id,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $article = Article::firstOrFail();
        $this->assertSame(ArticleSourceEnum::MANUAL->value, $article->source);
        $this->assertSame(['en'], array_keys($article->getTranslations('title')));
        $this->assertSame(3, $article->reading_minutes);
    }

    public function test_switching_language_drops_the_old_language_text(): void
    {
        $article = Article::create([
            'title' => ['ar' => 'عنوان'],
            'excerpt' => ['ar' => 'ملخص'],
            'body' => ['ar' => 'نص'],
            'slug' => 'switch-me',
            'article_category_id' => $this->category->id,
            'source' => ArticleSourceEnum::MANUAL->value,
            'lang' => LangEnum::ARABIC->value,
            'published_at' => now(),
        ]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm([
                'lang' => LangEnum::ENGLISH->value,
                'title.en' => 'Title',
                'excerpt.en' => 'Excerpt',
                'body.en' => 'Body text',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $article->refresh();
        $this->assertSame(['en'], array_keys($article->getTranslations('title')));
        $this->assertSame(['en'], array_keys($article->getTranslations('body')));
    }

    public function test_rss_article_can_be_edited_without_body(): void
    {
        $article = Article::create([
            'title' => ['en' => 'Imported'],
            'excerpt' => ['en' => 'Summary'],
            'slug' => 'imported',
            'article_category_id' => $this->category->id,
            'source' => ArticleSourceEnum::RSS->value,
            'source_name' => 'Example',
            'source_url' => 'https://example.test/imported',
            'lang' => LangEnum::ENGLISH->value,
            'published_at' => now(),
        ]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertOk()
            ->fillForm(['title.en' => 'Imported (fixed typo)'])
            ->call('save')
            ->assertHasNoFormErrors();

        $article->refresh();
        $this->assertSame('Imported (fixed typo)', $article->getTranslation('title', 'en'));
        $this->assertSame(ArticleSourceEnum::RSS->value, $article->source);
        $this->assertNull($article->reading_minutes);
    }
}
