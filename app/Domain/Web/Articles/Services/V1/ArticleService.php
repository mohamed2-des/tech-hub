<?php

namespace App\Domain\Web\Articles\Services\V1;

use App\Domain\Web\Articles\DTOs\ArticleFilterDTO;
use App\Models\Article\Article;
use App\Models\Article\ArticleRepository;
use App\Models\ArticleCategory\ArticleCategoryRepository;
use App\Models\User\User;

class ArticleService
{
    private const FEATURED_LIMIT = 5;

    public function __construct(
        private ArticleRepository $articleRepository,
        private ArticleCategoryRepository $categoryRepository,
    ) {}

    /** @param User|null $viewer the signed-in reader, if any: each row then carries their like/bookmark state */
    public function list(ArticleFilterDTO $filter, ?User $viewer = null)
    {
        return $this->articleRepository->webPaginate($filter->category, $filter->search, $filter->lang, $filter->per_page, null, $filter->sort, $viewer);
    }

    /**
     * The reader's "For you" feed: published articles from the categories they follow,
     * newest first. A reader who follows nothing gets an empty page.
     */
    public function forYou(User $user, ArticleFilterDTO $filter)
    {
        $categoryIds = $user->interests()->pluck('article_categories.id')->all();

        return $this->articleRepository->webPaginate(null, null, $filter->lang, $filter->per_page, $categoryIds, 'latest', $user);
    }

    public function featured(?User $viewer = null)
    {
        return $this->articleRepository->webFeatured(self::FEATURED_LIMIT, $viewer);
    }

    /**
     * One published article, plus the signed-in reader's like/bookmark state (null for guests).
     *
     * @return array{0: Article, 1: array{liked: bool, bookmarked: bool}|null}
     */
    public function show(string $slug, ?User $viewer = null): array
    {
        $article = $this->articleRepository->webFindBySlug($slug);

        return [$article, $viewer ? $this->articleRepository->viewerFlags($viewer, $article) : null];
    }

    public function categories()
    {
        return $this->categoryRepository->webActive();
    }
}
