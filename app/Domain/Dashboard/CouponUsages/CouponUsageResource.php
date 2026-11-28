<?php

namespace App\Domain\Dashboard\CouponUsages;

use App\Domain\Dashboard\CouponUsages\Pages\CreateCouponUsage;
use App\Domain\Dashboard\CouponUsages\Pages\EditCouponUsage;
use App\Domain\Dashboard\CouponUsages\Pages\ListCouponUsages;
use App\Domain\Dashboard\CouponUsages\Pages\ViewCouponUsage;
use App\Domain\Dashboard\CouponUsages\Schemas\CouponUsageForm;
use App\Domain\Dashboard\CouponUsages\Schemas\CouponUsageInfolist;
use App\Domain\Dashboard\CouponUsages\Tables\CouponUsagesTable;
use App\Models\CouponUsage\CouponUsage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CouponUsageResource extends Resource
{
    protected static ?string $model = CouponUsage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return CouponUsageForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CouponUsageInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CouponUsagesTable::configure($table);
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
            'index' => ListCouponUsages::route('/'),
            // 'create' => CreateCouponUsage::route('/create'),
            'view' => ViewCouponUsage::route('/{record}'),
            // 'edit' => EditCouponUsage::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.coupon.navigation_group');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.coupon_usage.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.coupon_usage.plural');
    }
}
