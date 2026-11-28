<?php

namespace App\Models\Banner\Eloquent;

use App\Models\Banner\BannerRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentBannerRepository extends EloquentBaseRepository implements BannerRepository
{
    public function getActiveBanners()
    {
        return $this->model
            ->where('is_active', true)
            ->orderBy('order_column')
            ->with(['media', 'auction'])
            ->get();
    }
}
