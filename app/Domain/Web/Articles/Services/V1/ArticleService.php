<?php

namespace App\Domain\Web\Articles\Services\V1;

use App\Domain\Web\Articles\DTOs\ArticleFilterDTO;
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

    public function list(ArticleFilterDTO $filter)
    {
        return $this->articleRepository->webPaginate($filter->category, $filter->search, $filter->lang, $filter->per_page);
    }

    /**
     * The reader's "For you" feed: published articles from the categories they follow,
     * newest first. A reader who follows nothing gets an empty page.
     */
    public function forYou(User $user, ArticleFilterDTO $filter)
    {
        $categoryIds = $user->interests()->pluck('article_categories.id')->all();

        return $this->articleRepository->webPaginate(null, null, $filter->lang, $filter->per_page, $categoryIds);
    }

    public function featured()
    {
        return $this->articleRepository->webFeatured(self::FEATURED_LIMIT);
    }

    public function show(string $slug)
    {
        return $this->articleRepository->webFindBySlug($slug);
    }

    public function categories()
    {
        return $this->categoryRepository->webActive();
    }
}
