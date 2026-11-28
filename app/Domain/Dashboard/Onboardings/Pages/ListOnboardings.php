<?php

namespace App\Domain\Dashboard\Onboardings\Pages;

use App\Domain\Dashboard\Onboardings\OnboardingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOnboardings extends ListRecords
{
    protected static string $resource = OnboardingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function reorderTable(array $order, int|string|null $draggedRecordKey = null): void
    {
        app(\App\Models\Onboarding\OnboardingRepository::class)->reorderOnboardings($order);
    }
}
