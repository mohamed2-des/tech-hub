<?php

namespace App\Domain\Core\Rating\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Domain\Core\Rating\DTOs\RatingDTO;
use App\Domain\Core\Rating\Service\RatingService;
use App\Domain\Core\Shared\Http\Resources\V1\UserResource;
use App\Domain\Core\Rating\Http\Resources\RatingResource;
use App\Domain\Core\Rating\Http\Requests\V1\StoreRatingRequest;

class RatingController extends Controller
{
    public function __construct(private RatingService $ratingService) {
    }

    public function rateUser(StoreRatingRequest $request)
    {
        $data = $request->validated();
        $rate = $this->ratingService->rateUser(RatingDTO::fromRequest($data));
        return responseSuccess((object)[],getLogicLang('rateUserd_successfully'));
    }


    public function userRatings()
    {

        $user = auth()->user();

        $ratings = $this->ratingService->userRatings($user->id);
        return responseSuccess(data: [
            'user' => UserResource::make($ratings['user']),
            'ratings_count' => $ratings['ratings_count'],
            'ratings' => RatingResource::collection($ratings['ratings']),
            'rating_stats' => $ratings['rating_stats'],
        ], message: getLogicLang('ratings_fetched_successfully'), pagination: responsePagination($ratings['ratings']));
    }


}
