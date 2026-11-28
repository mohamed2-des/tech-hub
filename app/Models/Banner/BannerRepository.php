<?php

namespace App\Models\Banner;

use App\Repositories\BaseRepository;

interface BannerRepository extends BaseRepository
{
    public function getActiveBanners();
}
