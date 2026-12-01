<?php

namespace App\Domain\Web\Engagement\Services\V1;

use App\Domain\Web\Articles\DTOs\ArticleFilterDTO;
use App\Models\Article\ArticleRepository;
use App\Models\User\User;

/** Likes and bookmarks on published articles, and the reader's library. */
class EngagementService
{
    public function __construct(private ArticleRepository $articleRepository) {}

    /** @return array{liked: bool, likes_count: int} */
    public function setLiked(User $user, string $slug, bool $liked): array
    {
        $article = $this->articleRepository->webFindBySlug($slug);
        $this->articleRepository->setLiked($user, $article, $liked);

        return ['liked' => $liked, 'likes_count' => $this->articleRepository->likesCount($article)];
    }

    /** @return array{bookmarked: bool} */
    public function setBookmarked(User $user, string $slug, bool $bookmarked): array
    {
        $article = $this->articleRepository->webFindBySlug($slug);
        $this->articleRepository->setBookmarked($user, $article, $bookmarked);

        return ['bookmarked' => $bookmarked];
    }

    public function library(User $user, ArticleFilterDTO $filter)
    {
        return $this->articleRepository->webLibrary($user, $filter->per_page);
    }
}
