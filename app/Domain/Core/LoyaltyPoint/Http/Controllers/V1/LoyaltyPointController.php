<?php

namespace App\Domain\Core\LoyaltyPoint\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Domain\Core\LoyaltyPoint\Http\Requests\V1\StoreLoyaltyPointRequest;
use App\Domain\Core\LoyaltyPoint\Http\Requests\V1\UpdateLoyaltyPointRequest;
use App\Domain\Core\LoyaltyPoint\Http\Resources\V1\LoyaltyPointResource;
use App\Domain\Core\LoyaltyPoint\Services\V1\LoyaltyPointService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
class LoyaltyPointController extends Controller
{
    public function __construct(
        protected LoyaltyPointService $service
    ) {}

    public function index()
    {
        $user = Auth::user();
        $LoyaltyPoints = $this->service->getUserLoyaltyPointsData($user);
        
        return responseSuccess(data: $LoyaltyPoints, message: getLogicLang('retrieve_success'));
    }


}
