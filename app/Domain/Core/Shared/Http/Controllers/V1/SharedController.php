<?php

namespace App\Domain\Core\Shared\Http\Controllers\V1;

use App\Domain\Core\Shared\Http\Resources\V1\CityResource;
use App\Domain\Core\Shared\Services\V1\SharedService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SharedController extends Controller
{
    public function __construct(private SharedService $sharedService) {}

    public function cities(Request $request)
    {
        $cities = $this->sharedService->getCities();

        return responseSuccess(CityResource::collection($cities), getLogicLang('retrieve_success'));
    }

    public function privacyPolicy(Request $request)
    {
        return responseSuccess(['content' => $this->sharedService->getPrivacyPolicy()], getLogicLang('retrieve_success'));
    }

    public function media(Request $request)
    {
        return responseSuccess($this->sharedService->getMedia(), getLogicLang('retrieve_success'));
    }

    public function termsAndConditions(Request $request)
    {
        return responseSuccess(['content' => $this->sharedService->getTermsAndConditions()], getLogicLang('retrieve_success'));
    }

    public function aboutUs(Request $request)
    {
        return responseSuccess(['content' => $this->sharedService->getAboutUs()], getLogicLang('retrieve_success'));
    }

    public function changeLanguage(Request $request)
    {
        $request->validate([
            'language' => 'required|string|in:1,2',
        ]);
        $this->sharedService->changeUserLanguage($request->user(), $request->language);

        return responseSuccess((object) [], getLogicLang('update_success'));
    }
}
