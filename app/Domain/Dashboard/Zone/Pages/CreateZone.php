<?php

namespace App\Domain\Dashboard\Zone\Pages;

use App\Domain\Dashboard\Zone\ZoneResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Cache;

class CreateZone extends CreateRecord
{
    protected static string $resource = ZoneResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Ensure points field is not null
        if (!isset($data['points']) || $data['points'] === null) {
            $data['points'] = [];
        }
        return $data;
    }

    protected function afterCreate(): void
    {
        // Clear zones cache after creating a new zone
        Cache::forget('zones:active');
    }
}


