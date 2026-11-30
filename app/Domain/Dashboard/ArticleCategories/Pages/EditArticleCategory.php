<?php

namespace App\Domain\Dashboard\ArticleCategories\Pages;

use App\Domain\Dashboard\ArticleCategories\ArticleCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditArticleCategory extends EditRecord
{
    protected static string $resource = ArticleCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn ($record): bool => $record->isInUse())
                ->tooltip(fn ($record): ?string => $record->isInUse() ? __('dashboard.article_categories.delete_blocked') : null),
        ];
    }
}
