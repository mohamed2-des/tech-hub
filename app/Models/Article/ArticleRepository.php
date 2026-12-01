<?php
namespace App\Models\Article;

use App\Repositories\BaseRepository;

interface ArticleRepository extends BaseRepository
{
    public function adminIndex();
    public function adminShow($id);
    public function adminCreate($data);
    public function adminUpdate($model, $data);
    public function adminDelete($model);
    public function adminUpdateMany($ids, $data);
    public function adminDeleteMany($ids);

    /** Published articles for the web, newest first, optionally filtered. */
    /** @param int[]|null $categoryIds restricts to these categories ("For you"); [] matches nothing */
    public function webPaginate(?string $categorySlug, ?string $search, ?int $lang, int $perPage, ?array $categoryIds = null);
    public function webFeatured(int $limit);
    public function webFindBySlug(string $slug);
    public function existsBySourceUrl(string $url): bool;
    public function slugExists(string $slug): bool;
}
