<?php

namespace App\Domain\Dashboard\Articles;

use App\Domain\Dashboard\Articles\Pages\CreateArticle;
use App\Domain\Dashboard\Articles\Pages\EditArticle;
use App\Domain\Dashboard\Articles\Pages\ListArticles;
use App\Domain\Dashboard\Articles\Schemas\ArticleForm;
use App\Domain\Dashboard\Articles\Tables\ArticlesTable;
use App\Models\Article\Article;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.articles.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.articles.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.articles.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.articles.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return ArticleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArticlesTable::configure($table);
    }

    /** Trashed articles are reachable through the TrashedFilter, so drop the soft-delete scope here. */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArticles::route('/'),
            'create' => CreateArticle::route('/create'),
            'edit' => EditArticle::route('/{record}/edit'),
        ];
    }
}
