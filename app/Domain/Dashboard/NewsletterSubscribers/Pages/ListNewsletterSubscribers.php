<?php

namespace App\Domain\Dashboard\NewsletterSubscribers\Pages;

use App\Domain\Dashboard\NewsletterSubscribers\NewsletterSubscriberResource;
use Filament\Resources\Pages\ListRecords;

class ListNewsletterSubscribers extends ListRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    public function mount(): void
    {
        parent::mount();

        // Opening the list clears the "new subscribers" badge for this admin
        NewsletterSubscriberResource::markSeen();
    }
}
