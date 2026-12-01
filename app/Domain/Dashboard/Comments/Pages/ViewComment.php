<?php

namespace App\Domain\Dashboard\Comments\Pages;

use App\Domain\Dashboard\Comments\CommentResource;
use App\Domain\Dashboard\Comments\Tables\CommentsTable;
use Filament\Resources\Pages\ViewRecord;

class ViewComment extends ViewRecord
{
    protected static string $resource = CommentResource::class;

    protected function getHeaderActions(): array
    {
        return CommentsTable::moderationActions();
    }
}
