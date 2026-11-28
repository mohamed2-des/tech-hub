<?php

namespace App\Domain\Dashboard\Banners;

use App\Domain\Dashboard\Banners\Pages\CreateBanner;
use App\Domain\Dashboard\Banners\Pages\EditBanner;
use App\Domain\Dashboard\Banners\Pages\ListBanners;
use App\Domain\Dashboard\Banners\Pages\ViewBanner;
use App\Domain\Dashboard\Banners\Schemas\BannerForm;
use App\Domain\Dashboard\Banners\Tables\BannersTable;
use App\Models\Banner\Banner;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-photo';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return __('dashboard.banner.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.banner.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.banner.plural');
    }

    public static function form(Schema $schema): Schema
    {
        return BannerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BannersTable::configure($table);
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
            'index' => ListBanners::route('/'),
            'create' => CreateBanner::route('/create'),
            'view' => ViewBanner::route('/{record}'),
            'edit' => EditBanner::route('/{record}/edit'),
        ];
    }
}
