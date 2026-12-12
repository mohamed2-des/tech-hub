<?php

namespace Tests\Feature\Dashboard;

use App\Domain\Dashboard\ContactUs\ContactUsResource;
use App\Domain\Dashboard\ContactUs\Pages\ViewContactUs;
use App\Domain\Dashboard\RssFeeds\RssFeedResource;
use App\Domain\Dashboard\Users\Pages\ListUsers;
use App\Domain\Dashboard\Users\UserResource;
use App\Enums\RssFeed\RssSyncStatusEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Admin\Admin;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\ContactUs\ContactUs;
use App\Models\RssFeed\RssFeed;
use App\Models\User\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NavigationBadgesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_badge_counts_unread_messages_only(): void
    {
        $this->assertNull(ContactUsResource::getNavigationBadge());

        ContactUs::create(['name' => 'A', 'message' => 'Hi', 'is_read' => false]);
        ContactUs::create(['name' => 'B', 'message' => 'Hi', 'is_read' => false]);
        ContactUs::create(['name' => 'C', 'message' => 'Hi', 'is_read' => true]);

        $this->assertSame('2', ContactUsResource::getNavigationBadge());
    }

    public function test_opening_a_message_marks_it_read(): void
    {
        $this->signInAdmin();
        $message = ContactUs::create(['name' => 'A', 'message' => 'Hi', 'is_read' => false]);

        Livewire::test(ViewContactUs::class, ['record' => $message->id])->assertOk();

        $this->assertTrue($message->fresh()->is_read);
        $this->assertNull(ContactUsResource::getNavigationBadge());
    }

    private function signInAdmin(): void
    {
        $admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('secret')]);
        $admin->assignRole(Role::create(['name' => 'super_admin', 'guard_name' => 'admin']));
        $this->actingAs($admin, 'admin');
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_feed_badge_counts_active_feeds_whose_last_sync_failed(): void
    {
        $category = ArticleCategory::create(['name' => ['en' => 'News'], 'slug' => 'news']);
        $feed = fn (string $name, bool $active, ?RssSyncStatusEnum $status) => RssFeed::create([
            'name' => $name, 'url' => "https://example.com/{$name}.xml", 'article_category_id' => $category->id,
            'lang' => LangEnum::ENGLISH->value, 'is_active' => $active, 'last_sync_status' => $status?->value,
        ]);

        $feed('ok', true, RssSyncStatusEnum::SUCCESS);
        $feed('never', true, null);
        $this->assertNull(RssFeedResource::getNavigationBadge());

        $feed('broken', true, RssSyncStatusEnum::FAILED);
        $feed('off', false, RssSyncStatusEnum::FAILED);

        $this->assertSame('1', RssFeedResource::getNavigationBadge());
    }

    public function test_reader_badge_counts_new_sign_ups_until_the_admin_opens_the_list(): void
    {
        $this->signInAdmin();

        // Before the first visit: the last 24 hours
        User::factory()->create(['created_at' => now()->subDays(2)]);
        User::factory()->count(2)->create();
        $this->assertSame('2', UserResource::getNavigationBadge());

        Livewire::test(ListUsers::class);
        $this->assertNull(UserResource::getNavigationBadge());

        $this->travel(1)->minutes();
        User::factory()->create();
        $this->assertSame('1', UserResource::getNavigationBadge());
    }
}
