<?php

namespace App\Models\CommentReport\Eloquent;

use App\Enums\Comment\CommentReportStatusEnum;
use App\Models\CommentReport\CommentReportRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentCommentReportRepository extends EloquentBaseRepository implements CommentReportRepository
{
    public function adminCreate($data)
    {
        return $this->model::create($data);
    }

    public function adminUpdate($model, $data)
    {
        $model->fill($data);
        $model->save();

        return $model;
    }

    public function adminDelete($model)
    {
        return $model->delete();
    }

    public function adminIndex()
    {
        return $this->all('created_at', request('order_by', 'desc'));
    }

    public function adminShow($id)
    {
        return $this->model::findOrFail($id);
    }

    public function adminUpdateMany($ids, $data)
    {
        return $this->model::whereIn('id', $ids)->update($data);
    }

    public function adminDeleteMany($ids)
    {
        return $this->model::whereIn('id', $ids)->delete();
    }

    public function existsFor(int $commentId, int $userId): bool
    {
        return $this->model::where('comment_id', $commentId)->where('user_id', $userId)->exists();
    }

    public function resolvePendingFor(int $commentId, int $status, ?int $adminId): int
    {
        return $this->model::where('comment_id', $commentId)
            ->where('status', CommentReportStatusEnum::PENDING->value)
            ->update(['status' => $status, 'resolved_by' => $adminId, 'resolved_at' => now(), 'updated_at' => now()]);
    }

    public function pendingCount(): int
    {
        return $this->model::where('status', CommentReportStatusEnum::PENDING->value)->count();
    }
}
