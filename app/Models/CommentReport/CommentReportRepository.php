<?php

namespace App\Models\CommentReport;

use App\Repositories\BaseRepository;

interface CommentReportRepository extends BaseRepository
{
    public function adminIndex();

    public function adminShow($id);

    public function adminCreate($data);

    public function adminUpdate($model, $data);

    public function adminDelete($model);

    public function adminUpdateMany($ids, $data);

    public function adminDeleteMany($ids);

    public function existsFor(int $commentId, int $userId): bool;

    /** Resolves every pending report on a comment at once (used by the dashboard actions). */
    public function resolvePendingFor(int $commentId, int $status, ?int $adminId): int;

    public function pendingCount(): int;
}
