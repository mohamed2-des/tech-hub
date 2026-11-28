<?php

declare(strict_types=1);

namespace App\Policies\LoyaltyPoint;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use Illuminate\Auth\Access\HandlesAuthorization;

class LoyaltyPointPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:LoyaltyPoint');
    }

    public function view(AuthUser $authUser, LoyaltyPoint $loyaltyPoint): bool
    {
        return $authUser->can('View:LoyaltyPoint');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:LoyaltyPoint');
    }

    public function update(AuthUser $authUser, LoyaltyPoint $loyaltyPoint): bool
    {
        return $authUser->can('Update:LoyaltyPoint');
    }

    public function delete(AuthUser $authUser, LoyaltyPoint $loyaltyPoint): bool
    {
        return $authUser->can('Delete:LoyaltyPoint');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:LoyaltyPoint');
    }

}