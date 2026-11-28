<?php

declare(strict_types=1);

namespace App\Policies\LoyaltySetting;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\LoyaltySetting\LoyaltySetting;
use Illuminate\Auth\Access\HandlesAuthorization;

class LoyaltySettingPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:LoyaltySetting');
    }

    public function view(AuthUser $authUser, LoyaltySetting $loyaltySetting): bool
    {
        return $authUser->can('View:LoyaltySetting');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:LoyaltySetting');
    }

    public function update(AuthUser $authUser, LoyaltySetting $loyaltySetting): bool
    {
        return $authUser->can('Update:LoyaltySetting');
    }

    public function delete(AuthUser $authUser, LoyaltySetting $loyaltySetting): bool
    {
        return $authUser->can('Delete:LoyaltySetting');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:LoyaltySetting');
    }

}