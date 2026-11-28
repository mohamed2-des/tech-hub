<?php

namespace App\Domain\Dashboard\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Operation;
use Spatie\Permission\Models\Role as ModelsRole;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('dashboard.user.name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label(__('dashboard.user.email'))
                    ->required()
                    ->email()
                    ->maxLength(255),

                // password
                TextInput::make('password')
                    ->label(__('dashboard.user.password'))
                    ->required()
                    ->password()
                    ->maxLength(255)
                    ->visibleOn(Operation::Create),
                TextInput::make('phone')
                    ->label(__('dashboard.user.phone'))
                    ->required()
                    ->maxLength(20),


                    Select::make('role_id')
                    ->label(__('dashboard.user.roles'))
                    ->translateLabel()
                    ->options(ModelsRole::pluck('name', 'id'))
                    ->required(),


                    Toggle::make('is_active')
                    ->label(__('dashboard.user.is_active'))
                    ->inline(false)
                    ->default(true)
                    ->onColor('success')
                    ->offColor('danger'),
            ]);
    }
}
