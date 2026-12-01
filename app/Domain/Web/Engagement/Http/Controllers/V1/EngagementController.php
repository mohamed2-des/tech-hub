<?php

namespace App\Domain\Web\Engagement\Http\Controllers\V1;

use App\Domain\Web\Articles\DTOs\ArticleFilterDTO;
use App\Domain\Web\Articles\Http\Resources\V1\ArticleResource;
use App\Domain\Web\Engagement\Http\Requests\V1\LibraryRequest;
use App\Domain\Web\Engagement\Services\V1\EngagementService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EngagementController extends Controller
{
    public function __construct(private EngagementService $engagementService) {}

    public function like(Request $request, string $slug)
    {
        return responseSuccess($this->engagementService->setLiked($request->user(), $slug, true), getLogicLang('article_liked'));
    }

    public function unlike(Request $request, string $slug)
    {
        return responseSuccess($this->engagementService->setLiked($request->user(), $slug, false), getLogicLang('article_unliked'));
    }

    public function bookmark(Request $request, string $slug)
    {
        return responseSuccess($this->engagementService->setBookmarked($request->user(), $slug, true), getLogicLang('article_saved'));
    }

    public function unbookmark(Request $request, string $slug)
    {
        return responseSuccess($this->engagementService->setBookmarked($request->user(), $slug, false), getLogicLang('article_unsaved'));
    }

    public function library(LibraryRequest $request)
    {
        $articles = $this->engagementService->library($request->user(), ArticleFilterDTO::fromRequest($request->validated()));

        return responseSuccess(ArticleResource::collection($articles), getLogicLang('retrieve_success'), 200, responsePagination($articles));
    }
}
