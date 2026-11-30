<?php

namespace App\Domain\Dashboard\RssFeeds\Pages;

use App\Domain\Dashboard\RssFeeds\RssFeedResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRssFeed extends CreateRecord
{
    protected static string $resource = RssFeedResource::class;
}
