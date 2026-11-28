<?php

namespace App\Domain\Dashboard\LoyaltySettings\Pages;

use App\Domain\Dashboard\LoyaltySettings\LoyaltySettingResource;
use Filament\Resources\Pages\ListRecords;

class ListLoyaltySettings extends ListRecords
{
    protected static string $resource = LoyaltySettingResource::class;

    public function mount(): void
    {
        // Redirect to edit page immediately (singleton pattern)
        $setting = LoyaltySettingResource::getRecord();
        $this->redirect(LoyaltySettingResource::getUrl('edit', ['record' => $setting->id]));
    }
}
