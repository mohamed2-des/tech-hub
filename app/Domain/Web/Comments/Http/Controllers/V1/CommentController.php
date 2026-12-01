<?php

namespace App\Domain\Web\Comments\Http\Controllers\V1;

use App\Domain\Web\Comments\DTOs\CommentDTO;
use App\Domain\Web\Comments\DTOs\ReportCommentDTO;
use App\Domain\Web\Comments\Http\Requests\V1\IndexCommentsRequest;
use App\Domain\Web\Comments\Http\Requests\V1\ReportCommentRequest;
use App\Domain\Web\Comments\Http\Requests\V1\StoreCommentRequest;
use App\Domain\Web\Comments\Http\Resources\V1\CommentResource;
use App\Domain\Web\Comments\Services\V1\CommentService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(private CommentService $commentService) {}

    /** Public: top-level comments, newest first, each with its replies. */
    public function index(IndexCommentsRequest $request, string $slug)
    {
        $comments = $this->commentService->list($slug, $request->validated('per_page'));

        return responseSuccess(CommentResource::collection($comments), getLogicLang('retrieve_success'), 200, responsePagination($comments));
    }

    public function store(StoreCommentRequest $request, string $slug)
    {
        $comment = $this->commentService->create($request->user(), $slug, CommentDTO::fromRequest($request->validated()));

        return responseSuccess(new CommentResource($comment), getLogicLang('comment_created'));
    }

    public function update(StoreCommentRequest $request, int $id)
    {
        $comment = $this->commentService->update($request->user(), $id, CommentDTO::fromRequest($request->validated()));

        return responseSuccess(new CommentResource($comment), getLogicLang('comment_updated'));
    }

    public function destroy(Request $request, int $id)
    {
        $this->commentService->delete($request->user(), $id);

        return responseSuccess((object) [], getLogicLang('comment_deleted'));
    }

    public function report(ReportCommentRequest $request, int $id)
    {
        $this->commentService->report($request->user(), $id, ReportCommentDTO::fromRequest($request->validated()));

        return responseSuccess((object) [], getLogicLang('comment_reported'));
    }
}
