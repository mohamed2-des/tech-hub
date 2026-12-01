<?php

namespace App\Domain\Web\Articles\Http\Controllers\V1;

use App\Domain\Web\Articles\DTOs\ArticleFilterDTO;
use App\Domain\Web\Articles\Http\Requests\V1\ForYouArticlesRequest;
use App\Domain\Web\Articles\Http\Requests\V1\IndexArticlesRequest;
use App\Domain\Web\Articles\Http\Resources\V1\ArticleCategoryResource;
use App\Domain\Web\Articles\Http\Resources\V1\ArticleDetailsResource;
use App\Domain\Web\Articles\Http\Resources\V1\ArticleResource;
use App\Domain\Web\Articles\Services\V1\ArticleService;
use App\Http\Controllers\Controller;

class ArticleController extends Controller
{
    public function __construct(private ArticleService $articleService) {}

    public function index(IndexArticlesRequest $request)
    {
        $articles = $this->articleService->list(ArticleFilterDTO::fromRequest($request->validated()));

        return responseSuccess(
            ArticleResource::collection($articles),
            getLogicLang('retrieve_success'),
            200,
            responsePagination($articles)
        );
    }

    /** 🔒 Articles from the categories the signed-in reader follows. */
    public function forYou(ForYouArticlesRequest $request)
    {
        $articles = $this->articleService->forYou($request->user(), ArticleFilterDTO::fromRequest($request->validated()));

        return responseSuccess(
            ArticleResource::collection($articles),
            getLogicLang('retrieve_success'),
            200,
            responsePagination($articles)
        );
    }

    public function featured()
    {
        return responseSuccess(
            ArticleResource::collection($this->articleService->featured()),
            getLogicLang('retrieve_success')
        );
    }

    public function show(string $slug)
    {
        return responseSuccess(
            new ArticleDetailsResource($this->articleService->show($slug)),
            getLogicLang('retrieve_success')
        );
    }

    public function categories()
    {
        return responseSuccess(
            ArticleCategoryResource::collection($this->articleService->categories()),
            getLogicLang('retrieve_success')
        );
    }
}
