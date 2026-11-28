<?php

namespace App\Domain\Dashboard\CancelReasons;

use App\Domain\Dashboard\CancelReasons\Pages\CreateCancelReason;
use App\Domain\Dashboard\CancelReasons\Pages\EditCancelReason;
use App\Domain\Dashboard\CancelReasons\Pages\ListCancelReasons;
use App\Domain\Dashboard\CancelReasons\Pages\ViewCancelReason;
use App\Domain\Dashboard\CancelReasons\Schemas\CancelReasonForm;
use App\Domain\Dashboard\CancelReasons\Schemas\CancelReasonInfolist;
use App\Domain\Dashboard\CancelReasons\Tables\CancelReasonsTable;
use App\Models\CancelReason\CancelReason;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CancelReasonResource extends Resource
{
    protected static ?string $model = CancelReason::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedXCircle;

    public static function form(Schema $schema): Schema
    {
        return CancelReasonForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CancelReasonInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CancelReasonsTable::configure($table);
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
            'index' => ListCancelReasons::route('/'),
            'create' => CreateCancelReason::route('/create'),
            'view' => ViewCancelReason::route('/{record}'),
            'edit' => EditCancelReason::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.cancel_reason.navigation_group');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.cancel_reason.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.cancel_reason.plural');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.cancel_reason.plural');
    }
}

