<?php

namespace App\Domain\Core\Shared\Http\Controllers\V1;

use App\Domain\Core\Shared\Services\V1\SharedService;
use App\Http\Controllers\Controller;

/** Static site content managed from the dashboard settings. */
class SharedController extends Controller
{
    public function __construct(private SharedService $sharedService) {}

    public function privacyPolicy()
    {
        return responseSuccess(['content' => $this->sharedService->getPrivacyPolicy()], getLogicLang('retrieve_success'));
    }

    public function media()
    {
        return responseSuccess($this->sharedService->getMedia(), getLogicLang('retrieve_success'));
    }

    public function termsAndConditions()
    {
        return responseSuccess(['content' => $this->sharedService->getTermsAndConditions()], getLogicLang('retrieve_success'));
    }

    public function aboutUs()
    {
        return responseSuccess(['content' => $this->sharedService->getAboutUs()], getLogicLang('retrieve_success'));
    }
}
