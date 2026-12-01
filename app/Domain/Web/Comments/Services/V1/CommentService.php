<?php

namespace App\Domain\Web\Comments\Services\V1;

use App\Domain\Core\Notifications\Services\V1\AdminNotificationService;
use App\Domain\Web\Comments\DTOs\CommentDTO;
use App\Domain\Web\Comments\DTOs\ReportCommentDTO;
use App\Enums\Comment\CommentReportReasonEnum;
use App\Enums\Comment\CommentReportStatusEnum;
use App\Models\Article\ArticleRepository;
use App\Models\Comment\Comment;
use App\Models\Comment\CommentRepository;
use App\Models\CommentReport\CommentReport;
use App\Models\CommentReport\CommentReportRepository;
use App\Models\User\User;

class CommentService
{
    private const PER_PAGE = 10;

    public function __construct(
        private CommentRepository $commentRepository,
        private CommentReportRepository $reportRepository,
        private ArticleRepository $articleRepository,
    ) {}

    public function list(string $slug, ?int $perPage)
    {
        $article = $this->articleRepository->webFindBySlug($slug);

        return $this->commentRepository->webPaginateForArticle($article->id, $perPage ?? self::PER_PAGE);
    }

    public function create(User $user, string $slug, CommentDTO $data): Comment
    {
        $article = $this->articleRepository->webFindBySlug($slug);

        if ($data->parentId !== null) {
            $parent = $this->commentRepository->findForWeb($data->parentId);
            if (! $parent || $parent->article_id !== $article->id) {
                abort(422, getLogicLang('comment_parent_mismatch'));
            }
            // One level only: replies always hang off a top-level comment
            if ($parent->isReply()) {
                abort(422, getLogicLang('comment_reply_to_reply'));
            }
        }

        $comment = $this->commentRepository->adminCreate([
            'article_id' => $article->id,
            'user_id' => $user->id,
            'parent_id' => $data->parentId,
            'body' => $data->body,
        ]);

        return $comment->load('author.media')->loadCount('replies');
    }

    public function update(User $user, int $id, CommentDTO $data): Comment
    {
        $comment = $this->ownComment($user, $id);
        $this->commentRepository->adminUpdate($comment, ['body' => $data->body, 'edited_at' => now()]);

        return $comment->load('author.media')->loadCount('replies');
    }

    public function delete(User $user, int $id): void
    {
        $this->commentRepository->adminDelete($this->ownComment($user, $id));
    }

    public function report(User $user, int $id, ReportCommentDTO $data): void
    {
        $comment = $this->commentRepository->findForWeb($id) ?? abort(404, getLogicLang('comment_not_found'));

        if ($comment->user_id === $user->id) {
            abort(422, getLogicLang('comment_report_own'));
        }
        if ($this->reportRepository->existsFor($comment->id, $user->id)) {
            abort(422, getLogicLang('comment_already_reported'));
        }

        $this->reportRepository->adminCreate([
            'comment_id' => $comment->id,
            'user_id' => $user->id,
            'reason' => $data->reason,
            'note' => $data->note,
            'status' => CommentReportStatusEnum::PENDING->value,
        ]);

        // Filament bell for admins who can review reports
        AdminNotificationService::notify(
            title: getLogicLang('admin_new_report_title'),
            body: getLogicLang('admin_new_report_body', [
                'reporter' => $user->name,
                'author' => $comment->author?->name ?? '—',
                'reason' => CommentReportReasonEnum::fromValue($data->reason)->label(),
            ]),
            actionUrl: url('/admin/comment-reports'),
            model: CommentReport::class,
        );
    }

    private function ownComment(User $user, int $id): Comment
    {
        $comment = $this->commentRepository->findForWeb($id) ?? abort(404, getLogicLang('comment_not_found'));
        if ($comment->user_id !== $user->id) {
            abort(403, getLogicLang('unauthorized_action'));
        }

        return $comment;
    }
}
