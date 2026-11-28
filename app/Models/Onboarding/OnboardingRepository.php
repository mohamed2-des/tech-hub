<?php

namespace App\Models\Onboarding;

use App\Repositories\BaseRepository;

interface OnboardingRepository extends BaseRepository
{
    public function getActiveOnboardings($type);

    public function adminIndex();

    public function adminCreate($data);

    public function adminUpdate($model, $data);

    public function adminDelete($model);

    public function reorderOnboardings(array $orderedIds);
}
