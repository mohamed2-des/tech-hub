<?php

namespace App\Domain\Core\Auth\Http\Controllers\V1;

use App\Core\Helpers\PhoneHelper;
use App\Domain\Core\Auth\DTOs\CompanyRegisterDTO;
use App\Domain\Core\Auth\DTOs\LocationDTO;
use App\Domain\Core\Auth\DTOs\LoginDTO;
use App\Domain\Core\Auth\DTOs\RegisterDTO;
use App\Domain\Core\Auth\DTOs\TechnicalRegisterDTO;
use App\Domain\Core\Auth\DTOs\UpdateProfileDTO;
use App\Domain\Core\Auth\Http\Requests\V1\CompanyRegisterRequest;
use App\Domain\Core\Auth\Http\Requests\V1\LoginRequest;
use App\Domain\Core\Auth\Http\Requests\V1\RegisterRequest;
use App\Domain\Core\Auth\Http\Requests\V1\TechnicalRegisterRequest;
use App\Domain\Core\Auth\Http\Requests\V1\UpdateLocationRequest;
use App\Domain\Core\Auth\Http\Requests\V1\UpdateProfileRequest;
use App\Domain\Core\Auth\Http\Resources\V1\LoginResource;
use App\Domain\Core\Auth\Services\V1\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService)
    {
    }

    public function checkPhone(Request $request){
        $request->validate([
            'phone' => 'required|string',
        ]);
        $normalizedPhone = PhoneHelper::normalize($request->phone);
        $exists = $this->authService->checkPhone($normalizedPhone);
        return responseSuccess(['exists' => $exists],getLogicLang('phone_check_success'));
    }

    public function login(LoginRequest $request)
    {
        $data = $request->validated();
        $user = $this->authService->login(LoginDTO::fromRequest($data));

        return responseSuccess(new LoginResource($user), getLogicLang('login_success'));
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $user = $this->authService->register(RegisterDTO::fromRequest($data));

        return responseSuccess(new LoginResource($user), getLogicLang('register_success'));
    }

    public function technicalRegister(TechnicalRegisterRequest $request)
    {
        $data = $request->validated();
         $this->authService->technicalRegister(TechnicalRegisterDTO::fromRequest($data));

        return responseSuccess((object)[], getLogicLang('success_wait_for_approval'));
    }


    public function updateLocation(UpdateLocationRequest $request)
    {
        $data = $request->validated();
        $this->authService->updateLocation(LocationDTO::fromRequest($data));
        return responseSuccess(null, getLogicLang('location_update_success'));
    }

    public function getProfile()
    {
        $user = $this->authService->getProfile();
        return responseSuccess(new LoginResource($user), getLogicLang('profile_get_success'));
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $data = $request->validated();
        $user = $this->authService->updateProfile(UpdateProfileDTO::fromRequest($data));
        return responseSuccess(new LoginResource($user), getLogicLang('profile_update_success'));
    }



    public function logout()
    {
        $this->authService->logout();
        return responseSuccess((object)[], getLogicLang('logout_success'));
    }

    public function deleteAccount(Request $request)
    {
        $this->authService->deleteAccount();
        return responseSuccess((object)[], getLogicLang('account_delete_success'));
    }

    public function checkDeleteAccount(Request $request)
    {
        $canDelete = $this->authService->canDeleteAccount();
        $message = $canDelete ? getLogicLang('account_check_delete_success') : getLogicLang('account_cannot_delete_due_to_active_data');
        return responseSuccess(['can_delete' => $canDelete], $message);
    }
}
