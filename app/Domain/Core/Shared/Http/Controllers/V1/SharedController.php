<?php

namespace App\Domain\Core\Shared\Http\Controllers\V1;

use App\Domain\Core\Banner\Http\Resources\V1\BannerResource;
use App\Domain\Core\Banner\Services\V1\BannerService;
use App\Domain\Core\Shared\Http\Resources\V1\CancelReasonResource;
use App\Domain\Core\Shared\Services\V1\SharedService;
use App\Domain\Core\Shared\Http\Resources\V1\CityResource;
use App\Domain\Core\Shared\Http\Resources\V1\NotificationResource;
use App\Domain\Core\Shared\Http\Resources\V1\OnboardingResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SharedController extends Controller
{

    public function __construct(private SharedService $sharedService, private BannerService $bannerService)
    {
    }
    public function onboardings(Request $request)
    {
        $type = $request->query('type', \App\Models\Onboarding\Onboarding::TYPE_CLIENT);
        $onboardings = $this->sharedService->getOnboardings($type);

        return responseSuccess(
            OnboardingResource::collection($onboardings),
            getLogicLang('retrieve_success')
        );
    }

    public function banners(Request $request)
    {
        $banners = $this->bannerService->getActiveBanners();
        return responseSuccess(BannerResource::collection($banners), getLogicLang('retrieve_success'));
    }

    public function cities(Request $request){
        $cities = $this->sharedService->getCities();
        return responseSuccess(CityResource::collection($cities),getLogicLang('retrieve_success'));
    }



    public function privacyPolicy(Request $request){
        $privacy = $this->sharedService->getPrivacyPolicy();
        return responseSuccess(['content' => $privacy], getLogicLang('retrieve_success'));
    }
    public function media(Request $request){
        $media = $this->sharedService->getMedia();
        return responseSuccess($media, getLogicLang('retrieve_success'));
    }

    public function percentagePolicy(Request $request)
    {
        return responseSuccess(
            ['content' => $this->sharedService->getPercentagePolicy()],
            getLogicLang('retrieve_success')
        );
    }

    public function termsAndConditions(Request $request){
        $terms = $this->sharedService->getTermsAndConditions();
        return responseSuccess(['content' => $terms], getLogicLang('retrieve_success'));
    }

    public function aboutUs(Request $request){
        $aboutUs = $this->sharedService->getAboutUs();
        return responseSuccess(['content' => $aboutUs], getLogicLang('retrieve_success'));
    }

    public function paymentMethods(Request $request){
        $paymentMethods = $this->sharedService->getPaymentMethods();
        return responseSuccess($paymentMethods, getLogicLang('retrieve_success'));
    }


    public function notifications(Request $request){
        $notifications = $this->sharedService->getNotificationsForUser($request->user());
        return responseSuccess(NotificationResource::collection($notifications), getLogicLang('retrieve_success'));
    }

    public function markASRead(Request $request){
        $this->sharedService->markAsRead($request->user());
        return responseSuccess((object)[], getLogicLang('update_success'));
    }

    public function changeNotificationStatus(Request $request){
        $this->sharedService->changeNotificationStatus($request->user());
        return responseSuccess((object)[], getLogicLang('update_success'));
    }

    public function changeLanguage(Request $request){
        $request->validate([
            'language' => 'required|string|in:1,2',
        ]);
        $this->sharedService->changeUserLanguage($request->user(), $request->language);
        return responseSuccess((object)[], getLogicLang('update_success'));
    }




}
