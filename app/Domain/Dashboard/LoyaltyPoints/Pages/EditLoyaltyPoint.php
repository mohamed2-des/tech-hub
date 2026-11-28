<?php

namespace App\Domain\Dashboard\LoyaltyPoints\Pages;

use App\Domain\Dashboard\LoyaltyPoints\LoyaltyPointResource;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLoyaltyPoint extends EditRecord
{
    protected static string $resource = LoyaltyPointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->type === LoyaltyPoint::TYPE_EARNING),
        ];
    }
    
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Prevent changing type to redemption if it's already redemption
        if ($this->record->type === LoyaltyPoint::TYPE_REDEMPTION) {
            $data['type'] = LoyaltyPoint::TYPE_REDEMPTION;
        } else {
            // Force type to be EARNING only
            $data['type'] = LoyaltyPoint::TYPE_EARNING;
            // Ensure points are positive for earning
            $data['points'] = abs($data['points']);
        }
        
        // Set pointable_type based on the selected pointable_id
        if (isset($data['pointable_id'])) {
            $data['pointable_type'] = \App\Models\Order\Order::class;
        }
        
        return $data;
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
