<?php

namespace App\Domain\Dashboard\Onboardings\Pages;

use App\Domain\Dashboard\Onboardings\OnboardingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOnboarding extends CreateRecord
{
    protected static string $resource = OnboardingResource::class;
}
