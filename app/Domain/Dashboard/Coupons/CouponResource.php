<?php

namespace App\Domain\Dashboard\Coupons;

use App\Domain\Dashboard\Coupons\Pages\CreateCoupon;
use App\Domain\Dashboard\Coupons\Pages\EditCoupon;
use App\Domain\Dashboard\Coupons\Pages\ListCoupons;
use App\Domain\Dashboard\Coupons\Pages\ViewCoupon;
use App\Domain\Dashboard\Coupons\Schemas\CouponForm;
use App\Domain\Dashboard\Coupons\Schemas\CouponInfolist;
use App\Domain\Dashboard\Coupons\Tables\CouponsTable;
use App\Models\Coupon\Coupon;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Coupon';

    public static function form(Schema $schema): Schema
    {
        return CouponForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CouponInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CouponsTable::configure($table);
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
            'index' => ListCoupons::route('/'),
            'create' => CreateCoupon::route('/create'),
            'view' => ViewCoupon::route('/{record}'),
            'edit' => EditCoupon::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.coupon.navigation_group');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.coupon.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.coupon.plural');
    }
}
