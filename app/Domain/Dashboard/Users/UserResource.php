<?php

namespace App\Domain\Dashboard\Users;

use App\Enums\User\RoleEnum;
use BackedEnum;
use App\Models\User\User;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use App\Domain\Dashboard\Users\Pages\EditUser;
use App\Domain\Dashboard\Users\Pages\ViewUser;
use App\Domain\Dashboard\Users\Pages\ListUsers;
use App\Domain\Dashboard\Users\Pages\CreateUser;
use App\Domain\Dashboard\Users\Schemas\UserForm;
use App\Domain\Dashboard\Users\Tables\UsersTable;
use App\Domain\Dashboard\Users\Schemas\UserInfolist;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    public static function getModelLabel(): string
    {
        return __('dashboard.user.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.user.plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.user.plural');
    }
    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.user.navigation_group');
    }
    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UserInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'view' => ViewUser::route('/{record}'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', RoleEnum::ADMIN->value);
    }

}
