<?php

namespace App\Domain\Dashboard\Comments;

use App\Domain\Dashboard\Comments\Pages\ListComments;
use App\Domain\Dashboard\Comments\Pages\ViewComment;
use App\Domain\Dashboard\Comments\Schemas\CommentInfolist;
use App\Domain\Dashboard\Comments\Tables\CommentsTable;
use App\Domain\Dashboard\Concerns\HasNewRecordsBadge;
use App\Models\Comment\Comment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/** Reader comments; admins review and remove them (readers write them on the website). */
class CommentResource extends Resource
{
    use HasNewRecordsBadge;

    protected static ?string $model = Comment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.comments.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.comments.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.comments.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.comments.plural');
    }

    public static function infolist(Schema $schema): Schema
    {
        return CommentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommentsTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /** Removed comments stay reachable through the TrashedFilter. */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListComments::route('/'),
            'view' => ViewComment::route('/{record}'),
        ];
    }
}
