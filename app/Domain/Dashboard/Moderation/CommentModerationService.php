<?php

namespace App\Domain\Dashboard\Moderation;

use App\Enums\Comment\CommentReportStatusEnum;
use App\Models\Comment\Comment;
use App\Models\Comment\CommentRepository;
use App\Models\CommentReport\CommentReportRepository;
use App\Models\User\UserRepository;
use Illuminate\Support\Facades\DB;

/** What an admin can do about a reported comment; shared by the Comments and Reports pages. */
class CommentModerationService
{
    public function __construct(
        private CommentRepository $commentRepository,
        private CommentReportRepository $reportRepository,
        private UserRepository $userRepository,
    ) {}

    /** Hides the comment from readers and closes its pending reports as "removed". */
    public function removeComment(Comment $comment, ?int $adminId): void
    {
        DB::transaction(function () use ($comment, $adminId) {
            if (! $comment->trashed()) {
                $this->commentRepository->adminDelete($comment);
            }
            $this->reportRepository->resolvePendingFor($comment->id, CommentReportStatusEnum::REMOVED->value, $adminId);
        });
    }

    /** The comment stays; its pending reports are closed as "dismissed". */
    public function dismissReports(Comment $comment, ?int $adminId): void
    {
        $this->reportRepository->resolvePendingFor($comment->id, CommentReportStatusEnum::DISMISSED->value, $adminId);
    }

    /** Suspends the comment's author: they are signed out everywhere and cannot sign in or interact. */
    public function suspendAuthor(Comment $comment): void
    {
        $author = $comment->author;
        if ($author && $author->is_active) {
            $this->userRepository->adminUpdate($author, ['is_active' => false]);
        }
    }
}
