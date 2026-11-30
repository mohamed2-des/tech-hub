<?php
namespace App\Models\Article\Eloquent;

use App\Models\Article\ArticleRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentArticleRepository extends EloquentBaseRepository implements ArticleRepository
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

    public function webPaginate(?string $categorySlug, ?string $search, int $perPage)
    {
        return $this->model::query()
            ->published()
            ->with(['category', 'media'])
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($search, fn ($q) => $q->where(fn ($s) => $s
                ->where('title->ar', 'like', "%{$search}%")
                ->orWhere('title->en', 'like', "%{$search}%")))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function webFeatured(int $limit)
    {
        return $this->model::query()
            ->published()
            ->where('is_featured', true)
            ->with(['category', 'media'])
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    public function webFindBySlug(string $slug)
    {
        return $this->model::query()
            ->published()
            ->with(['category', 'media'])
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function existsBySourceUrl(string $url): bool
    {
        // Trashed items count too: an admin-deleted RSS article must not be re-imported
        return $this->model::withTrashed()->where('source_url', $url)->exists();
    }

    public function slugExists(string $slug): bool
    {
        return $this->model::withTrashed()->where('slug', $slug)->exists();
    }
}
