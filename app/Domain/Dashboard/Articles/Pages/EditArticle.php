<?php

namespace App\Domain\Dashboard\Articles\Pages;

use App\Domain\Dashboard\Articles\ArticleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    private const LOCALIZED_FIELDS = ['title', 'excerpt', 'body'];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            RestoreAction::make(),
            ForceDeleteAction::make(),
        ];
    }

    /**
     * The form only submits the selected language, so replace (not merge) the translations:
     * switching an article's language must not leave the old language's text behind.
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        foreach (self::LOCALIZED_FIELDS as $field) {
            if (! empty($data[$field])) {
                $record->replaceTranslations($field, $data[$field]);
                unset($data[$field]);
            }
        }

        return parent::handleRecordUpdate($record, $data);
    }
}
