<?php

namespace App\Domain\Dashboard\ArticleCategories\Pages;

use App\Domain\Dashboard\ArticleCategories\ArticleCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticleCategory extends CreateRecord
{
    protected static string $resource = ArticleCategoryResource::class;
}
