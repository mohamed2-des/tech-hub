<?php

namespace App\Domain\Dashboard\LoyaltyPoints\Pages;

use App\Domain\Dashboard\LoyaltyPoints\LoyaltyPointResource;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use Filament\Resources\Pages\CreateRecord;

class CreateLoyaltyPoint extends CreateRecord
{
    protected static string $resource = LoyaltyPointResource::class;
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Force type to be EARNING only (admin cannot create redemption records)
        $data['type'] = LoyaltyPoint::TYPE_EARNING;
        
        // Ensure points are positive for earning
        $data['points'] = abs($data['points']);
        
        // Set pointable_type based on the selected pointable_id
        // For now, we'll determine it dynamically or you can make it a form field
        if (isset($data['pointable_id'])) {
            // Assuming Order model for now - you can make this dynamic
            $data['pointable_type'] = \App\Models\Order\Order::class;
        }
        
        return $data;
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
