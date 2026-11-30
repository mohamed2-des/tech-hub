<?php

declare(strict_types=1);

namespace App\Policies\RssFeed;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RssFeed\RssFeed;
use Illuminate\Auth\Access\HandlesAuthorization;

class RssFeedPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RssFeed');
    }

    public function view(AuthUser $authUser, RssFeed $rssFeed): bool
    {
        return $authUser->can('View:RssFeed');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RssFeed');
    }

    public function update(AuthUser $authUser, RssFeed $rssFeed): bool
    {
        return $authUser->can('Update:RssFeed');
    }

    public function delete(AuthUser $authUser, RssFeed $rssFeed): bool
    {
        return $authUser->can('Delete:RssFeed');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RssFeed');
    }

}