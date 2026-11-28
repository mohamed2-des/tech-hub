<?php

namespace App\Domain\Dashboard\Zone\Pages;

use App\Domain\Dashboard\Zone\ZoneResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache;

class EditZone extends EditRecord
{
    protected static string $resource = ZoneResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Ensure points field is not null
        if (!isset($data['points']) || $data['points'] === null) {
            $data['points'] = $this->record->points ?? [];
        }
        return $data;
    }

    protected function afterSave(): void
    {
        // Clear zones cache after updating a zone
        Cache::forget('zones:active');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label(__('dashboard.zone.delete'))
                ->after(function () {
                    // Clear zones cache after deleting a zone
                    Cache::forget('zones:active');
                }),
        ];
    }
}


