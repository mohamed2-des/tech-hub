<?php

namespace App\Domain\Dashboard\Comments\Pages;

use App\Domain\Dashboard\Comments\CommentResource;
use Filament\Resources\Pages\ListRecords;

class ListComments extends ListRecords
{
    protected static string $resource = CommentResource::class;

    public function mount(): void
    {
        parent::mount();

        // Opening the list clears the "new comments" badge for this admin
        CommentResource::markSeen();
    }
}
