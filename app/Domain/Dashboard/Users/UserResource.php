<?php

namespace App\Domain\Dashboard\Users;

use App\Domain\Dashboard\Concerns\HasNewRecordsBadge;
use App\Domain\Dashboard\Users\Pages\ListUsers;
use App\Domain\Dashboard\Users\Pages\ViewUser;
use App\Domain\Dashboard\Users\Schemas\UserInfolist;
use App\Domain\Dashboard\Users\Tables\UsersTable;
use App\Models\User\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * Website readers (they register on the frontend). Dashboard staff are Admin records
 * and are not listed here.
 */
class UserResource extends Resource
{
    use HasNewRecordsBadge;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return __('dashboard.reader.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.reader.plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.reader.plural');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.reader.navigation_group');
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /** Deleted readers stay reachable through the TrashedFilter. */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'view' => ViewUser::route('/{record}'),
        ];
    }
}
