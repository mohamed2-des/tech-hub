<?php

namespace Tests\Feature\Dashboard;

use App\Domain\Dashboard\CommentReports\Pages\ListCommentReports;
use App\Domain\Dashboard\Comments\Pages\ViewComment;
use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Comment\CommentReportReasonEnum;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Enums\Shared\LangEnum;
use App\Models\Admin\Admin;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\Comment\Comment;
use App\Models\CommentReport\CommentReport;
use App\Models\User\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private Comment $comment;

    private CommentReport $report;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('secret')]);
        $this->admin->assignRole(Role::create(['name' => 'super_admin', 'guard_name' => 'admin']));
        $this->actingAs($this->admin, 'admin');
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $category = ArticleCategory::create(['name' => ['en' => 'News'], 'slug' => 'news']);
        $article = Article::create([
            'title' => ['en' => 'Story'], 'excerpt' => ['en' => 'x'], 'slug' => 'story',
            'article_category_id' => $category->id, 'source' => ArticleSourceEnum::MANUAL->value,
            'lang' => LangEnum::ENGLISH->value, 'published_at' => now()->subHour(),
        ]);
        $this->comment = Comment::create(['article_id' => $article->id, 'user_id' => User::factory()->create()->id, 'body' => 'Spam link']);
        $this->report = CommentReport::create([
            'comment_id' => $this->comment->id, 'user_id' => User::factory()->create()->id,
            'reason' => CommentReportReasonEnum::SPAM->value, 'status' => CommentReportStatusEnum::PENDING->value,
        ]);
    }

    public function test_remove_comment_closes_its_reports(): void
    {
        Livewire::test(ListCommentReports::class)
            ->assertCanSeeTableRecords([$this->report])
            ->callTableAction('removeComment', $this->report);

        $this->assertSoftDeleted($this->comment);
        $this->assertSame(CommentReportStatusEnum::REMOVED->value, $this->report->fresh()->status);
        $this->assertSame($this->admin->id, $this->report->fresh()->resolved_by);
    }

    public function test_dismiss_keeps_the_comment(): void
    {
        Livewire::test(ListCommentReports::class)->callTableAction('dismiss', $this->report);

        $this->assertNotSoftDeleted($this->comment);
        $this->assertSame(CommentReportStatusEnum::DISMISSED->value, $this->report->fresh()->status);
    }

    public function test_suspend_author_from_the_comment_page_revokes_their_tokens(): void
    {
        $author = $this->comment->author;
        $author->createToken('web');

        Livewire::test(ViewComment::class, ['record' => $this->comment->getRouteKey()])
            ->assertOk()
            ->callAction('suspendAuthor');

        $this->assertFalse($author->fresh()->is_active);
        $this->assertSame(0, $author->tokens()->count());
    }
}
