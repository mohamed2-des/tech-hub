<?php

declare(strict_types=1);

namespace App\Policies\Zone;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Zone\Zone;
use Illuminate\Auth\Access\HandlesAuthorization;

class ZonePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Zone');
    }

    public function view(AuthUser $authUser, Zone $zone): bool
    {
        return $authUser->can('View:Zone');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Zone');
    }

    public function update(AuthUser $authUser, Zone $zone): bool
    {
        return $authUser->can('Update:Zone');
    }

    public function delete(AuthUser $authUser, Zone $zone): bool
    {
        return $authUser->can('Delete:Zone');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Zone');
    }

}