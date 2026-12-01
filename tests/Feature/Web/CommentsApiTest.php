<?php

namespace Tests\Feature\Web;

use App\Enums\Article\ArticleSourceEnum;
use App\Enums\Comment\CommentReportReasonEnum;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Enums\Shared\LangEnum;
use App\Jobs\SendAdminNotification;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\Comment\Comment;
use App\Models\User\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CommentsApiTest extends TestCase
{
    use RefreshDatabase;

    private Article $article;

    protected function setUp(): void
    {
        parent::setUp();
        $category = ArticleCategory::create(['name' => ['en' => 'News'], 'slug' => 'news']);
        $this->article = Article::create([
            'title' => ['en' => 'Story'], 'excerpt' => ['en' => 'Summary'], 'slug' => 'story',
            'article_category_id' => $category->id, 'source' => ArticleSourceEnum::MANUAL->value,
            'lang' => LangEnum::ENGLISH->value, 'published_at' => now()->subHour(),
        ]);
    }

    public function test_reader_comments_and_replies_one_level_deep(): void
    {
        $reader = User::factory()->create();

        $parentId = $this->actingAs($reader)->postJson('/api/v1/web/articles/story/comments', ['body' => "  Great read!\r\n\r\n\r\n\r\nThanks  "])
            ->assertOk()
            ->assertJsonPath('data.body', "Great read!\n\nThanks")
            ->assertJsonPath('data.can.edit', true)
            ->json('data.id');

        $replyId = $this->actingAs($reader)->postJson('/api/v1/web/articles/story/comments', ['body' => 'Agreed', 'parent_id' => $parentId])
            ->assertOk()
            ->json('data.id');

        $this->actingAs($reader)->postJson('/api/v1/web/articles/story/comments', ['body' => 'Too deep', 'parent_id' => $replyId])->assertStatus(422);

        $this->app['auth']->forgetGuards();
        $this->getJson('/api/v1/web/articles/story/comments')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.replies_count', 1)
            ->assertJsonPath('data.0.replies.0.body', 'Agreed')
            ->assertJsonPath('data.0.can.report', false);
        $this->getJson('/api/v1/web/articles')->assertJsonPath('data.0.comments_count', 2);
    }

    public function test_reply_must_target_a_comment_on_the_same_article(): void
    {
        $other = Article::create([
            'title' => ['en' => 'Other'], 'excerpt' => ['en' => 'x'], 'slug' => 'other',
            'article_category_id' => $this->article->article_category_id, 'source' => ArticleSourceEnum::MANUAL->value,
            'lang' => LangEnum::ENGLISH->value, 'published_at' => now()->subHour(),
        ]);
        $foreign = Comment::create(['article_id' => $other->id, 'user_id' => User::factory()->create()->id, 'body' => 'Elsewhere']);

        $this->actingAs(User::factory()->create())
            ->postJson('/api/v1/web/articles/story/comments', ['body' => 'Hi', 'parent_id' => $foreign->id])
            ->assertStatus(422);
    }

    public function test_only_the_author_edits_or_deletes(): void
    {
        $author = User::factory()->create();
        $comment = Comment::create(['article_id' => $this->article->id, 'user_id' => $author->id, 'body' => 'Original']);

        $this->actingAs(User::factory()->create())->patchJson("/api/v1/web/comments/{$comment->id}", ['body' => 'Hacked'])->assertStatus(403);
        $this->actingAs(User::factory()->create())->deleteJson("/api/v1/web/comments/{$comment->id}")->assertStatus(403);

        $this->actingAs($author)->patchJson("/api/v1/web/comments/{$comment->id}", ['body' => 'Edited'])
            ->assertOk()
            ->assertJsonPath('data.body', 'Edited')
            ->assertJsonPath('data.edited', true);
        $this->actingAs($author)->deleteJson("/api/v1/web/comments/{$comment->id}")->assertOk();
        $this->assertSoftDeleted($comment);
    }

    public function test_deleted_parent_stays_as_a_placeholder_while_it_has_replies(): void
    {
        $author = User::factory()->create();
        $parent = Comment::create(['article_id' => $this->article->id, 'user_id' => $author->id, 'body' => 'Parent']);
        Comment::create(['article_id' => $this->article->id, 'user_id' => $author->id, 'parent_id' => $parent->id, 'body' => 'Reply']);
        $lonely = Comment::create(['article_id' => $this->article->id, 'user_id' => $author->id, 'body' => 'Alone']);
        $parent->delete();
        $lonely->delete();

        $this->getJson('/api/v1/web/articles/story/comments')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.is_deleted', true)
            ->assertJsonPath('data.0.body', null)
            ->assertJsonPath('data.0.author', null)
            ->assertJsonPath('data.0.replies.0.body', 'Reply');
    }

    public function test_reporting_rules_and_admin_notification(): void
    {
        Queue::fake();
        $author = User::factory()->create();
        $reporter = User::factory()->create();
        $comment = Comment::create(['article_id' => $this->article->id, 'user_id' => $author->id, 'body' => 'Spammy']);
        $payload = ['reason' => CommentReportReasonEnum::SPAM->value, 'note' => 'Links everywhere'];

        $this->actingAs($author)->postJson("/api/v1/web/comments/{$comment->id}/report", $payload)->assertStatus(422);
        $this->actingAs($reporter)->postJson("/api/v1/web/comments/{$comment->id}/report", ['reason' => 99])->assertStatus(422);
        $this->actingAs($reporter)->postJson("/api/v1/web/comments/{$comment->id}/report", $payload)->assertOk();
        $this->actingAs($reporter)->postJson("/api/v1/web/comments/{$comment->id}/report", $payload)->assertStatus(422);

        $this->assertDatabaseHas('comment_reports', [
            'comment_id' => $comment->id, 'user_id' => $reporter->id, 'status' => CommentReportStatusEnum::PENDING->value,
        ]);
        Queue::assertPushed(SendAdminNotification::class);
    }

    public function test_suspending_a_reader_revokes_tokens_and_blocks_commenting(): void
    {
        $reader = User::factory()->create();
        $token = $reader->createToken('web')->plainTextToken;

        $reader->update(['is_active' => false]);

        $this->assertSame(0, $reader->tokens()->count());
        $this->withToken($token)->postJson('/api/v1/web/articles/story/comments', ['body' => 'Hello'])->assertStatus(401);
        $this->actingAs($reader)->postJson('/api/v1/web/articles/story/comments', ['body' => 'Hello'])->assertStatus(403);
    }

    public function test_guests_and_unverified_readers_cannot_comment(): void
    {
        $this->postJson('/api/v1/web/articles/story/comments', ['body' => 'Hello'])->assertStatus(401);
        $this->actingAs(User::factory()->unverified()->create())->postJson('/api/v1/web/articles/story/comments', ['body' => 'Hello'])->assertStatus(403);
    }
}
