<?php

namespace App\Domain\Core\Banner\Services\V1;

use App\Models\Banner\BannerRepository;

class BannerService
{
    public function __construct(private BannerRepository $bannerRepository) {}

    public function getActiveBanners()
    {
        return $this->bannerRepository->getActiveBanners();
    }
}
