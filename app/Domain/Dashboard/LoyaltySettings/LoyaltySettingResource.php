<?php

namespace App\Domain\Dashboard\LoyaltySettings;

use App\Domain\Dashboard\LoyaltySettings\Pages\EditLoyaltySetting;
use App\Domain\Dashboard\LoyaltySettings\Pages\ListLoyaltySettings;
use App\Domain\Dashboard\LoyaltySettings\Schemas\LoyaltySettingForm;
use App\Models\LoyaltySetting\LoyaltySetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LoyaltySettingResource extends Resource
{
    protected static ?string $model = LoyaltySetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;

    public static function getNavigationLabel(): string
    {
        return __('dashboard.loyalty_setting.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.loyalty_setting.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.loyalty_setting.plural');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.loyalty_point.navigation_group');
    }

    /**
     * Get the single loyalty setting record or create one if it doesn't exist
     */
    public static function getRecord(): LoyaltySetting
    {
        return LoyaltySetting::firstOrCreate(
            [],
            [
                'points_per_amount' => 1,
                'amount_unit' => 10.00,
                'monery_per_points' => 10.00,
                'points_unit' => 100,
                'is_active' => true,
            ]
        );
    }

    public static function form(Schema $schema): Schema
    {
        return LoyaltySettingForm::configure($schema);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLoyaltySettings::route('/'),
            'edit' => EditLoyaltySetting::route('/{record}/edit'),
        ];
    }

    public static function getNavigationUrl(): string
    {
        $setting = static::getRecord();
        return static::getUrl('edit', ['record' => $setting->id]);
    }
}
