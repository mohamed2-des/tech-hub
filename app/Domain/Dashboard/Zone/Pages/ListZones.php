<?php

namespace App\Domain\Dashboard\Zone\Pages;

use App\Domain\Dashboard\Zone\ZoneResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListZones extends ListRecords
{
    protected static string $resource = ZoneResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label(__('dashboard.zone.create')),
        ];
    }
}


