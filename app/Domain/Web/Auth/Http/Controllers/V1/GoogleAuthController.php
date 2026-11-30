<?php

namespace App\Domain\Web\Auth\Http\Controllers\V1;

use App\Domain\Web\Auth\Http\Requests\V1\GoogleExchangeRequest;
use App\Domain\Web\Auth\Http\Resources\V1\AuthSessionResource;
use App\Domain\Web\Auth\Services\V1\GoogleAuthService;
use App\Http\Controllers\Controller;

class GoogleAuthController extends Controller
{
    public function __construct(private GoogleAuthService $googleAuthService) {}

    /** Opened as a full-page navigation from the frontend's "Continue with Google" button. */
    public function redirect()
    {
        return $this->googleAuthService->redirect();
    }

    /** Google sends the browser here; it always ends on the frontend, with a code or an error. */
    public function callback()
    {
        return redirect()->away($this->googleAuthService->callbackRedirectUrl());
    }

    public function exchange(GoogleExchangeRequest $request)
    {
        [$user, $token, $isNew] = $this->googleAuthService->exchange($request->validated('code'));

        return responseSuccess(new AuthSessionResource($user, $token, $isNew), getLogicLang('auth_logged_in'));
    }
}
