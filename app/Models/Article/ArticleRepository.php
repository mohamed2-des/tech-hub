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
    /**
     * @param  int[]|null  $categoryIds  restricts to these categories ("For you"); [] matches nothing
     * @param  string  $sort  'latest' (newest first) or 'popular' (most likes, then most comments)
     * @param  mixed  $viewer  the signed-in reader, whose like/bookmark state each row then carries
     */
    public function webPaginate(?string $categorySlug, ?string $search, ?int $lang, int $perPage, ?array $categoryIds = null, string $sort = 'latest', $viewer = null);

    public function webFeatured(int $limit, $viewer = null);

    public function webFindBySlug(string $slug);

    public function existsBySourceUrl(string $url): bool;

    public function slugExists(string $slug): bool;

    /** Imported articles that have no cover yet, newest first. */
    public function rssWithoutCover(int $limit);

    // Reader engagement (likes, bookmarks)
    public function setLiked($user, $article, bool $liked): void;

    public function setBookmarked($user, $article, bool $bookmarked): void;

    /** @return array{liked: bool, bookmarked: bool} */
    public function viewerFlags($user, $article): array;

    public function likesCount($article): int;

    /** The reader's saved articles, newest saved first. */
    public function webLibrary($user, int $perPage);
}
