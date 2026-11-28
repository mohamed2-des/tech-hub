<?php

namespace App\Domain\Core\Zone\Services\V1;

use App\Enums\User\RoleEnum;
use App\Models\Zone\ZoneRepository;
use Illuminate\Support\Facades\Cache;

class ZoneService
{
    public function __construct(
        protected ZoneRepository $zoneRepository
    ) {}

    /**
     * Get cached active zones (in-memory caching)
     */
    public function getCachedActiveZones()
    {
        return Cache::remember('zones:active', 3600, function () {
            return $this->zoneRepository->getActiveZones();
        });
    }

    /**
     * Clear zones cache
     */
    public function clearZonesCache(): void
    {
        Cache::forget('zones:active');
    }

    /**
     * Find zone by point coordinates
     */
    public function findZoneByPoint(float $lat, float $lng): ?object
    {
        return $this->zoneRepository->findZoneByPoint($lat, $lng);
    }
    
}

