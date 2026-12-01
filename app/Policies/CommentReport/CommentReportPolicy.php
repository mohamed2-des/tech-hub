<?php

declare(strict_types=1);

namespace App\Policies\CommentReport;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CommentReport\CommentReport;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommentReportPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CommentReport');
    }

    public function view(AuthUser $authUser, CommentReport $record): bool
    {
        return $authUser->can('View:CommentReport');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CommentReport');
    }

    public function update(AuthUser $authUser, CommentReport $record): bool
    {
        return $authUser->can('Update:CommentReport');
    }

    public function delete(AuthUser $authUser, CommentReport $record): bool
    {
        return $authUser->can('Delete:CommentReport');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CommentReport');
    }

    public function restore(AuthUser $authUser, CommentReport $record): bool
    {
        return $authUser->can('Restore:CommentReport');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CommentReport');
    }

    public function forceDelete(AuthUser $authUser, CommentReport $record): bool
    {
        return $authUser->can('ForceDelete:CommentReport');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CommentReport');
    }

}