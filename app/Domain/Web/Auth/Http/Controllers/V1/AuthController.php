<?php

namespace App\Domain\Web\Auth\Http\Controllers\V1;

use App\Domain\Web\Auth\DTOs\LoginDTO;
use App\Domain\Web\Auth\DTOs\RegisterDTO;
use App\Domain\Web\Auth\DTOs\ResetPasswordDTO;
use App\Domain\Web\Auth\Http\Requests\V1\ForgotPasswordRequest;
use App\Domain\Web\Auth\Http\Requests\V1\LoginRequest;
use App\Domain\Web\Auth\Http\Requests\V1\RegisterRequest;
use App\Domain\Web\Auth\Http\Requests\V1\ResetPasswordRequest;
use App\Domain\Web\Auth\Http\Resources\V1\AuthSessionResource;
use App\Domain\Web\Auth\Http\Resources\V1\UserResource;
use App\Domain\Web\Auth\Services\V1\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register(RegisterRequest $request)
    {
        [$user, $token] = $this->authService->register(RegisterDTO::fromRequest($request->validated()));

        return responseSuccess(new AuthSessionResource($user, $token, isNew: true), getLogicLang('auth_registered'));
    }

    public function login(LoginRequest $request)
    {
        [$user, $token] = $this->authService->login(LoginDTO::fromRequest($request->validated()));

        return responseSuccess(new AuthSessionResource($user, $token), getLogicLang('auth_logged_in'));
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return responseSuccess((object) [], getLogicLang('auth_logged_out'));
    }

    public function me(Request $request)
    {
        return responseSuccess(new UserResource($this->authService->me($request->user())), getLogicLang('retrieve_success'));
    }

    /** The link's id/hash are route params; `expires` and `signature` are checked by the `signed:relative` middleware. */
    public function verifyEmail(int $id, string $hash)
    {
        $verified = $this->authService->verifyEmail($id, $hash);

        return responseSuccess((object) [], getLogicLang($verified ? 'auth_email_verified' : 'auth_email_already_verified'));
    }

    public function resendVerification(Request $request)
    {
        $this->authService->resendVerification($request->user());

        return responseSuccess((object) [], getLogicLang('auth_verification_sent'));
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $this->authService->sendResetLink($request->validated('email'));

        return responseSuccess((object) [], getLogicLang('auth_reset_link_sent'));
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $this->authService->resetPassword(ResetPasswordDTO::fromRequest($request->validated()));

        return responseSuccess((object) [], getLogicLang('auth_password_reset'));
    }
}
