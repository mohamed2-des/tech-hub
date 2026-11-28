<?php

declare(strict_types=1);

namespace App\Policies\CouponUsage;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CouponUsage\CouponUsage;
use Illuminate\Auth\Access\HandlesAuthorization;

class CouponUsagePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CouponUsage');
    }

    public function view(AuthUser $authUser, CouponUsage $couponUsage): bool
    {
        return $authUser->can('View:CouponUsage');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CouponUsage');
    }

    public function update(AuthUser $authUser, CouponUsage $couponUsage): bool
    {
        return $authUser->can('Update:CouponUsage');
    }

    public function delete(AuthUser $authUser, CouponUsage $couponUsage): bool
    {
        return $authUser->can('Delete:CouponUsage');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CouponUsage');
    }

}