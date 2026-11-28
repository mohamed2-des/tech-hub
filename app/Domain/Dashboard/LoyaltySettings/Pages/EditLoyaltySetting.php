<?php

namespace App\Domain\Dashboard\LoyaltySettings\Pages;

use App\Domain\Dashboard\LoyaltySettings\LoyaltySettingResource;
use Filament\Resources\Pages\EditRecord;

class EditLoyaltySetting extends EditRecord
{
    protected static string $resource = LoyaltySettingResource::class;

    public function mount(int | string $record = null): void
    {
        // Get or create the single loyalty setting record
        $setting = LoyaltySettingResource::getRecord();
        
        // Set the record ID so Filament knows which record to edit
        parent::mount($setting->id);
    }

    protected function getRedirectUrl(): string
    {
        $setting = LoyaltySettingResource::getRecord();
        return $this->getResource()::getUrl('edit', ['record' => $setting->id]);
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return __('dashboard.loyalty_setting.saved_successfully');
    }
}
