<?php

declare(strict_types=1);

namespace App\Policies\ArticleCategory;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ArticleCategory\ArticleCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class ArticleCategoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ArticleCategory');
    }

    public function view(AuthUser $authUser, ArticleCategory $articleCategory): bool
    {
        return $authUser->can('View:ArticleCategory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ArticleCategory');
    }

    public function update(AuthUser $authUser, ArticleCategory $articleCategory): bool
    {
        return $authUser->can('Update:ArticleCategory');
    }

    public function delete(AuthUser $authUser, ArticleCategory $articleCategory): bool
    {
        return $authUser->can('Delete:ArticleCategory');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ArticleCategory');
    }

}