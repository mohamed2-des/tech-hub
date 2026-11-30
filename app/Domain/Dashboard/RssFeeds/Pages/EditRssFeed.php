<?php

namespace App\Domain\Dashboard\RssFeeds\Pages;

use App\Domain\Dashboard\RssFeeds\RssFeedResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRssFeed extends EditRecord
{
    protected static string $resource = RssFeedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
