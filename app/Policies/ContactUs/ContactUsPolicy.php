<?php

declare(strict_types=1);

namespace App\Policies\ContactUs;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ContactUs\ContactUs;
use Illuminate\Auth\Access\HandlesAuthorization;

class ContactUsPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ContactUs');
    }

    public function view(AuthUser $authUser, ContactUs $contactUs): bool
    {
        return $authUser->can('View:ContactUs');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ContactUs');
    }

    public function update(AuthUser $authUser, ContactUs $contactUs): bool
    {
        return $authUser->can('Update:ContactUs');
    }

    public function delete(AuthUser $authUser, ContactUs $contactUs): bool
    {
        return $authUser->can('Delete:ContactUs');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ContactUs');
    }

}