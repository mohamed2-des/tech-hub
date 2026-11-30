<?php

namespace App\Domain\Dashboard\Articles\Pages;

use App\Domain\Dashboard\Articles\ArticleResource;
use App\Enums\Article\ArticleSourceEnum;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    /** Articles written in the dashboard are always manual; RSS items come from the importer. */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['source'] = ArticleSourceEnum::MANUAL->value;

        return $data;
    }
}
