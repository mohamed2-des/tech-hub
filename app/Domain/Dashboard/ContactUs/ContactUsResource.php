<?php

namespace App\Domain\Dashboard\ContactUs;

use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\ContactUs\ContactUs;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use App\Domain\Dashboard\ContactUs\Pages\ViewContactUs;
use App\Domain\Dashboard\ContactUs\Pages\ListContactUs;
use App\Domain\Dashboard\ContactUs\Schemas\ContactUsForm;
use App\Domain\Dashboard\ContactUs\Tables\ContactUsTable;
use App\Domain\Dashboard\ContactUs\Schemas\ContactUsInfolist;

class ContactUsResource extends Resource
{
    protected static ?string $model = ContactUs::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?string $recordTitleAttribute = 'name';

    /** Messages nobody has opened yet; opening one marks it read (ViewContactUs). */
    public static function getNavigationBadge(): ?string
    {
        $unread = static::getModel()::where('is_read', false)->count();

        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('dashboard.contact_us.badge_tooltip');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.contact_us.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.contact_us.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.contact_us.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.contact_us.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return ContactUsForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ContactUsInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactUsTable::configure($table);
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
            'index' => ListContactUs::route('/'),
            'view' => ViewContactUs::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Contact Us entries are created via API only
    }
}

