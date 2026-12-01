<?php

namespace App\Models\Comment;

use App\Repositories\BaseRepository;

interface CommentRepository extends BaseRepository
{
    public function adminIndex();

    public function adminShow($id);

    public function adminCreate($data);

    public function adminUpdate($model, $data);

    public function adminDelete($model);

    public function adminUpdateMany($ids, $data);

    public function adminDeleteMany($ids);

    /**
     * Top-level comments of an article, newest first, each with its replies (oldest first).
     * Deleted top-level comments are kept only while they still have visible replies.
     */
    public function webPaginateForArticle(int $articleId, int $perPage);

    public function findForWeb(int $id): ?Comment;
}
