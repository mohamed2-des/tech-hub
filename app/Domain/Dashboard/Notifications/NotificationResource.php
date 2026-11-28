<?php

namespace App\Domain\Dashboard\Notifications;

use App\Domain\Dashboard\Notifications\Pages\CreateNotification;
use App\Domain\Dashboard\Notifications\Schemas\NotificationForm;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;

class NotificationResource extends Resource
{
    protected static ?string $model = Model::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = null;

    protected static ?string $modelLabel = null;

    protected static ?string $pluralModelLabel = null;

    public static function form(Schema $schema): Schema
    {
        return NotificationForm::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'index' => CreateNotification::route('/'),
        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.notifications.send_notification');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.notifications.navigation_group');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.notifications.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.notifications.plural');
    }
}
