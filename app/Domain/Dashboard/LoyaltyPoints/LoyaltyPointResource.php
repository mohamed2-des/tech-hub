<?php

namespace App\Domain\Dashboard\LoyaltyPoints;

use App\Domain\Dashboard\LoyaltyPoints\Pages\CreateLoyaltyPoint;
use App\Domain\Dashboard\LoyaltyPoints\Pages\EditLoyaltyPoint;
use App\Domain\Dashboard\LoyaltyPoints\Pages\ListLoyaltyPoints;
use App\Domain\Dashboard\LoyaltyPoints\Pages\ViewLoyaltyPoint;
use App\Domain\Dashboard\LoyaltyPoints\Schemas\LoyaltyPointForm;
use App\Domain\Dashboard\LoyaltyPoints\Schemas\LoyaltyPointInfolist;
use App\Domain\Dashboard\LoyaltyPoints\Tables\LoyaltyPointsTable;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LoyaltyPointResource extends Resource
{
    protected static ?string $model = LoyaltyPoint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    public static function getNavigationLabel(): string
    {
        return __('dashboard.loyalty_point.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.loyalty_point.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.loyalty_point.plural');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.loyalty_point.navigation_group');
    }

    public static function form(Schema $schema): Schema
    {
        return LoyaltyPointForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LoyaltyPointInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LoyaltyPointsTable::configure($table);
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
            'index' => ListLoyaltyPoints::route('/'),
            // 'create' => CreateLoyaltyPoint::route('/create'),
            'view' => ViewLoyaltyPoint::route('/{record}'),
            // 'edit' => EditLoyaltyPoint::route('/{record}/edit'),
        ];
    }
}
