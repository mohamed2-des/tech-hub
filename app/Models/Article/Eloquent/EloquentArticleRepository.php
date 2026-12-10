<?php

namespace App\Models\Article\Eloquent;

use App\Enums\Article\ArticleSourceEnum;
use App\Models\Article\ArticleRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentArticleRepository extends EloquentBaseRepository implements ArticleRepository
{
    /** Translatable fields the web search looks in: [column, JSON path] */
    private const SEARCHABLE_JSON_PATHS = [
        ['title', '$.ar'],
        ['title', '$.en'],
        ['excerpt', '$.ar'],
        ['excerpt', '$.en'],
    ];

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

    public function webPaginate(?string $categorySlug, ?string $search, ?int $lang, int $perPage, ?array $categoryIds = null, string $sort = 'latest', $viewer = null)
    {
        // Case-insensitive, with % and _ typed by the reader treated as literal characters
        $like = $search !== null && $search !== '' ? '%'.addcslashes(mb_strtolower($search), '%_\\').'%' : null;

        return $this->model::query()
            ->published()
            ->with(['category', 'media'])
            ->withEngagementCounts()
            ->withViewerFlags($viewer)
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($categoryIds !== null, fn ($q) => $q->whereIn('article_category_id', $categoryIds))
            ->when($lang, fn ($q) => $q->where('lang', $lang))
            ->when($like, fn ($q) => $q->where(function ($s) use ($like) {
                // JSON values compare with a binary collation in MySQL, so lower-case both sides
                foreach (self::SEARCHABLE_JSON_PATHS as [$column, $path]) {
                    $s->orWhereRaw("LOWER(JSON_EXTRACT({$column}, ?)) LIKE ?", [$path, $like]);
                }
            }))
            ->when($sort === 'popular', fn ($q) => $q->orderByDesc('likes_count')->orderByDesc('comments_count'))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function webFeatured(int $limit, $viewer = null)
    {
        return $this->model::query()
            ->published()
            ->where('is_featured', true)
            ->with(['category', 'media'])
            ->withEngagementCounts()
            ->withViewerFlags($viewer)
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    public function webFindBySlug(string $slug)
    {
        return $this->model::query()
            ->published()
            ->with(['category', 'media'])
            ->withEngagementCounts()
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

    public function rssWithoutCover(int $limit)
    {
        return $this->model::query()
            ->where('source', ArticleSourceEnum::RSS->value)
            ->whereNotNull('source_url')
            ->where(fn ($q) => $q->whereNull('image_url')->orWhere('image_url', ''))
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    /* ----------------------------- Reader engagement ----------------------------- */

    public function setLiked($user, $article, bool $liked): void
    {
        $liked ? $article->likers()->syncWithoutDetaching([$user->id]) : $article->likers()->detach($user->id);
    }

    public function setBookmarked($user, $article, bool $bookmarked): void
    {
        $bookmarked ? $article->savers()->syncWithoutDetaching([$user->id]) : $article->savers()->detach($user->id);
    }

    public function viewerFlags($user, $article): array
    {
        return [
            'liked' => $article->likers()->whereKey($user->id)->exists(),
            'bookmarked' => $article->savers()->whereKey($user->id)->exists(),
        ];
    }

    public function likesCount($article): int
    {
        return $article->likers()->count();
    }

    public function webLibrary($user, int $perPage)
    {
        // Newest saved first; hidden or deleted articles drop out of the list
        return $user->bookmarkedArticles()
            ->published()
            ->with(['category', 'media'])
            ->withEngagementCounts()
            ->withViewerFlags($user)
            ->orderByPivot('created_at', 'desc')
            ->paginate($perPage);
    }
}
