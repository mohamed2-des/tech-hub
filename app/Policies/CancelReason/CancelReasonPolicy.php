<?php

declare(strict_types=1);

namespace App\Policies\CancelReason;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CancelReason\CancelReason;
use Illuminate\Auth\Access\HandlesAuthorization;

class CancelReasonPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CancelReason');
    }

    public function view(AuthUser $authUser, CancelReason $cancelReason): bool
    {
        return $authUser->can('View:CancelReason');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CancelReason');
    }

    public function update(AuthUser $authUser, CancelReason $cancelReason): bool
    {
        return $authUser->can('Update:CancelReason');
    }

    public function delete(AuthUser $authUser, CancelReason $cancelReason): bool
    {
        return $authUser->can('Delete:CancelReason');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CancelReason');
    }

}