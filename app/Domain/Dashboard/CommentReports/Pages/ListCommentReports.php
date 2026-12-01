<?php

namespace App\Domain\Dashboard\CommentReports\Pages;

use App\Domain\Dashboard\CommentReports\CommentReportResource;
use Filament\Resources\Pages\ListRecords;

class ListCommentReports extends ListRecords
{
    protected static string $resource = CommentReportResource::class;
}
