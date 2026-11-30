<?php
namespace App\Models\ArticleCategory\Eloquent;

use App\Models\ArticleCategory\ArticleCategoryRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentArticleCategoryRepository extends EloquentBaseRepository implements ArticleCategoryRepository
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

    public function webActive()
    {
        // Only sections with something to read, so a tab never opens an empty list
        return $this->model::where('is_active', true)
            ->whereHas('articles', fn ($q) => $q->published())
            ->orderBy('order')
            ->get();
    }
}
