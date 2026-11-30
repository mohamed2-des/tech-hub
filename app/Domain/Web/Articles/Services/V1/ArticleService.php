<?php

namespace App\Domain\Web\Articles\Services\V1;

use App\Domain\Web\Articles\DTOs\ArticleFilterDTO;
use App\Models\Article\ArticleRepository;
use App\Models\ArticleCategory\ArticleCategoryRepository;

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
