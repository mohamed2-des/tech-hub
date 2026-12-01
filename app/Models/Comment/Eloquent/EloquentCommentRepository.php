<?php

namespace App\Models\Comment\Eloquent;

use App\Models\Comment\Comment;
use App\Models\Comment\CommentRepository;
use App\Repositories\EloquentBaseRepository;
use Illuminate\Database\Eloquent\Builder;

class EloquentCommentRepository extends EloquentBaseRepository implements CommentRepository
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

    public function webPaginateForArticle(int $articleId, int $perPage)
    {
        $withAuthor = fn ($q) => $q->with('media');

        return $this->model::withTrashed()
            ->where('article_id', $articleId)
            ->topLevel()
            // A deleted comment only stays as a placeholder while it still has replies
            ->where(fn (Builder $q) => $q->whereNull('deleted_at')->orWhereHas('replies'))
            ->with([
                'author' => $withAuthor,
                'replies' => fn ($q) => $q->with(['author' => $withAuthor])->oldest()->oldest('id'),
            ])
            ->withCount('replies')
            ->latest()
            ->latest('id')
            ->paginate($perPage);
    }

    public function findForWeb(int $id): ?Comment
    {
        return $this->model::with(['author.media', 'article'])->find($id);
    }
}
