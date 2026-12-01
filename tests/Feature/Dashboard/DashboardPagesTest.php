<?php

namespace Tests\Feature\Dashboard;

use App\Domain\Dashboard\ArticleCategories\Pages\ListArticleCategories;
use App\Domain\Dashboard\Articles\Pages\ListArticles;
use App\Domain\Dashboard\CommentReports\Pages\ListCommentReports;
use App\Domain\Dashboard\Comments\Pages\ListComments;
use App\Domain\Dashboard\ContactUs\Pages\ListContactUs;
use App\Domain\Dashboard\FAQs\Pages\ListFaqs;
use App\Domain\Dashboard\NewsletterSubscribers\Pages\ListNewsletterSubscribers;
use App\Domain\Dashboard\RssFeeds\Pages\ListRssFeeds;
use App\Domain\Dashboard\Settings\Pages\ManageContent;
use App\Domain\Dashboard\Settings\Pages\ManageMedia;
use App\Domain\Dashboard\Users\Pages\ListUsers;
use App\Models\Admin\Admin;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** Every page left in the admin panel must open without errors. */
class DashboardPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('secret')]);
        $admin->assignRole(Role::create(['name' => 'super_admin', 'guard_name' => 'admin']));
        $this->actingAs($admin, 'admin');
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public static function pages(): array
    {
        return [
            'dashboard' => [Dashboard::class],
            'articles' => [ListArticles::class],
            'article categories' => [ListArticleCategories::class],
            'rss feeds' => [ListRssFeeds::class],
            'newsletter' => [ListNewsletterSubscribers::class],
            'contact us' => [ListContactUs::class],
            'comments' => [ListComments::class],
            'comment reports' => [ListCommentReports::class],
            'faqs' => [ListFaqs::class],
            'users' => [ListUsers::class],
            'settings content' => [ManageContent::class],
            'settings media' => [ManageMedia::class],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $page): void
    {
        Livewire::test($page)->assertOk();
    }
}
