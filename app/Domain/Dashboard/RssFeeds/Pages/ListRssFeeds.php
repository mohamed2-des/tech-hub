<?php

namespace App\Domain\Dashboard\RssFeeds\Pages;

use App\Domain\Dashboard\RssFeeds\RssFeedResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRssFeeds extends ListRecords
{
    protected static string $resource = RssFeedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
