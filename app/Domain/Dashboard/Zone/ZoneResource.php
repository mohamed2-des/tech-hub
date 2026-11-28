<?php

namespace App\Domain\Dashboard\Zone;

use App\Domain\Dashboard\Zone\Pages\CreateZone;
use App\Domain\Dashboard\Zone\Pages\EditZone;
use App\Domain\Dashboard\Zone\Pages\ListZones;
use App\Domain\Dashboard\Zone\Schemas\ZoneForm;
use App\Domain\Dashboard\Zone\Tables\ZonesTable;
use App\Models\Zone\Zone;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ZoneResource extends Resource
{

    protected static ?string $model = Zone::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    public static function getNavigationLabel(): string
    {
        return __('dashboard.zone.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.zone.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.zone.plural');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.zone.navigation_group');
    }

    public static function form(Schema $schema): Schema
    {
        return ZoneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZonesTable::configure($table);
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
            'index' => ListZones::route('/'),
            'create' => CreateZone::route('/create'),
            'edit' => EditZone::route('/{record}/edit'),
        ];
    }

    public static function getTranslatableLocales(): array
    {
        return ['en', 'ar'];
    }
}


