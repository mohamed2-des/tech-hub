<?php

namespace App\Domain\Web\Account\Http\Controllers\V1;

use App\Domain\Web\Account\DTOs\DeleteAccountDTO;
use App\Domain\Web\Account\DTOs\UpdateProfileDTO;
use App\Domain\Web\Account\Http\Requests\V1\DeleteAccountRequest;
use App\Domain\Web\Account\Http\Requests\V1\UpdateInterestsRequest;
use App\Domain\Web\Account\Http\Requests\V1\UpdateProfileRequest;
use App\Domain\Web\Account\Services\V1\AccountService;
use App\Domain\Web\Auth\Http\Resources\V1\UserResource;
use App\Http\Controllers\Controller;

class AccountController extends Controller
{
    public function __construct(private AccountService $accountService) {}

    /** Multipart when an avatar is attached, which is why it is POST rather than PATCH. */
    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = $this->accountService->updateProfile($request->user(), UpdateProfileDTO::fromRequest($request->validated()));

        return responseSuccess(new UserResource($user), getLogicLang('account_profile_updated'));
    }

    public function updateInterests(UpdateInterestsRequest $request)
    {
        $user = $this->accountService->updateInterests($request->user(), array_map('intval', $request->validated('interests')));

        return responseSuccess(new UserResource($user), getLogicLang('account_interests_updated'));
    }

    public function destroy(DeleteAccountRequest $request)
    {
        $this->accountService->delete($request->user(), DeleteAccountDTO::fromRequest($request->validated()));

        return responseSuccess((object) [], getLogicLang('account_deleted'));
    }
}
