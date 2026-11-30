<?php

namespace App\Domain\Web\Account\Services\V1;

use App\Domain\Web\Account\DTOs\DeleteAccountDTO;
use App\Domain\Web\Account\DTOs\UpdateProfileDTO;
use App\Models\User\User;
use App\Models\User\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AccountService
{
    public function __construct(private UserRepository $userRepository) {}

    public function updateProfile(User $user, UpdateProfileDTO $data): User
    {
        $changes = array_filter(['name' => $data->name, 'lang' => $data->lang], fn ($value) => $value !== null);
        if ($changes !== []) {
            $this->userRepository->adminUpdate($user, $changes);
        }

        if ($data->avatar) {
            $user->addMedia($data->avatar)->toMediaCollection('avatar');
        } elseif ($data->removeAvatar) {
            $user->clearMediaCollection('avatar');
        }

        return $user->refresh()->load('interests');
    }

    /** @param int[] $categoryIds */
    public function updateInterests(User $user, array $categoryIds): User
    {
        $this->userRepository->syncInterests($user, $categoryIds);

        return $user->load('interests');
    }

    /**
     * Signs the reader out everywhere, removes their picture and personal data, and soft-deletes them.
     * The row stays so future comments can read "deleted reader"; the email is released for a new account.
     */
    public function delete(User $user, DeleteAccountDTO $data): void
    {
        if ($user->password !== null) {
            if (! Hash::check((string) $data->password, $user->password)) {
                abort(422, getLogicLang('account_wrong_password'));
            }
        } elseif ($data->confirmEmail !== mb_strtolower($user->email)) {
            abort(422, getLogicLang('account_email_mismatch'));
        }

        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->clearMediaCollection('avatar');
            $this->userRepository->syncInterests($user, []);
            $this->userRepository->adminUpdate($user, [
                'name' => null,
                'email' => "deleted-{$user->id}@deleted.invalid",
                'password' => null,
                'google_id' => null,
            ]);
            $this->userRepository->adminDelete($user);
        });
    }
}
