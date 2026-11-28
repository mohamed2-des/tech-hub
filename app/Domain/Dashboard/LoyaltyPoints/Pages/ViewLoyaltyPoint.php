<?php

namespace App\Domain\Dashboard\LoyaltyPoints\Pages;

use App\Domain\Dashboard\LoyaltyPoints\LoyaltyPointResource;
use App\Models\LoyaltyPoint\LoyaltyPoint;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLoyaltyPoint extends ViewRecord
{
    protected static string $resource = LoyaltyPointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\EditAction::make()
            //     ->visible(fn () => $this->record->type === LoyaltyPoint::TYPE_EARNING),
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->type === LoyaltyPoint::TYPE_EARNING),
        ];
    }
}
