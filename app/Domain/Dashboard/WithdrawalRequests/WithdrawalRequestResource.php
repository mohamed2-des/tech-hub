<?php

namespace App\Domain\Dashboard\WithdrawalRequests;

use App\Domain\Dashboard\WithdrawalRequests\Pages\ListWithdrawalRequests;
use App\Domain\Dashboard\WithdrawalRequests\Pages\ViewWithdrawalRequest;
use App\Domain\Dashboard\WithdrawalRequests\Schemas\WithdrawalRequestInfolist;
use App\Domain\Dashboard\WithdrawalRequests\Tables\WithdrawalRequestsTable;
use App\Models\WithdrawalRequest\WithdrawalRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class WithdrawalRequestResource extends Resource
{
    protected static ?string $model = WithdrawalRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $recordTitleAttribute = 'code';

    public static function getNavigationGroup(): ?string
    {
        return __('dashboard.withdrawal_requests.navigation_group');
    }

    public static function getNavigationLabel(): string
    {
        return __('dashboard.withdrawal_requests.plural');
    }

    public static function getModelLabel(): string
    {
        return __('dashboard.withdrawal_requests.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('dashboard.withdrawal_requests.plural');
    }

    public static function infolist(Schema $schema): Schema
    {
        return WithdrawalRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WithdrawalRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWithdrawalRequests::route('/'),
            'view' => ViewWithdrawalRequest::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'processedBy']);
    }
}
