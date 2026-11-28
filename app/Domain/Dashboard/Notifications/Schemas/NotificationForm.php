<?php

namespace App\Domain\Dashboard\Notifications\Schemas;

use App\Enums\User\RoleEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class NotificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('dashboard.notifications.form.section_title'))
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title.ar')
                            ->label(__('dashboard.notifications.form.title_ar'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('title.en')
                            ->label(__('dashboard.notifications.form.title_en'))
                            ->required()
                            ->maxLength(255),

                        TextInput::make('body.ar')
                            ->label(__('dashboard.notifications.form.body_ar'))
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('body.en')
                            ->label(__('dashboard.notifications.form.body_en'))
                            ->required()
                            ->columnSpanFull(),

                        Select::make('recipient_type')
                            ->label(__('dashboard.notifications.form.recipient_type'))
                            ->options([
                                'users' => __('dashboard.notifications.form.recipient_users'),
                                'all' => __('dashboard.notifications.form.recipient_all'),
                            ])
                            ->required()
                            ->native(false)
                            ->live()
                            ->columnSpanFull(),

                        Select::make('provider_type')
                            ->label(__('dashboard.notifications.form.provider_type'))
                            ->options([
                                RoleEnum::PROVIDER->value => __('dashboard.notifications.form.provider_provider'),
                                'all' => __('dashboard.notifications.form.provider_all'),
                            ])
                            ->visible(fn (Get $get): bool => $get('recipient_type') === 'providers_freelance')
                            ->native(false)
                            ->columnSpanFull(),

                        
                    ])
                    ->columns(2),
            ]);
    }
}
