<?php

declare(strict_types=1);

namespace App\Policies\NewsletterSubscriber;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\NewsletterSubscriber\NewsletterSubscriber;
use Illuminate\Auth\Access\HandlesAuthorization;

class NewsletterSubscriberPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:NewsletterSubscriber');
    }

    public function view(AuthUser $authUser, NewsletterSubscriber $newsletterSubscriber): bool
    {
        return $authUser->can('View:NewsletterSubscriber');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:NewsletterSubscriber');
    }

    public function update(AuthUser $authUser, NewsletterSubscriber $newsletterSubscriber): bool
    {
        return $authUser->can('Update:NewsletterSubscriber');
    }

    public function delete(AuthUser $authUser, NewsletterSubscriber $newsletterSubscriber): bool
    {
        return $authUser->can('Delete:NewsletterSubscriber');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:NewsletterSubscriber');
    }

}