<?php

namespace App\Domain\Dashboard\ArticleCategories;

use App\Domain\Dashboard\ArticleCategories\Pages\CreateArticleCategory;
use App\Domain\Dashboard\ArticleCategories\Pages\EditArticleCategory;
use App\Domain\Dashboard\ArticleCategories\Pages\ListArticleCategories;
use App\Domain\Dashboard\ArticleCategories\Schemas\ArticleCategoryForm;
use App\Domain\Dashboard\ArticleCategories\Tables\ArticleCategoriesTable;
use App\Models\ArticleCategory\ArticleCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ArticleCategoryResource extends Resource
{
    protected static ?string $model = ArticleCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.articles.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.article_categories.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.article_categories.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.article_categories.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return ArticleCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArticleCategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArticleCategories::route('/'),
            'create' => CreateArticleCategory::route('/create'),
            'edit' => EditArticleCategory::route('/{record}/edit'),
        ];
    }
}
