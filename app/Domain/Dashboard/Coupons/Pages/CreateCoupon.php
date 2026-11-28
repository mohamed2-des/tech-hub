<?php

namespace App\Domain\Dashboard\Coupons\Pages;

use App\Domain\Dashboard\Coupons\CouponResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCoupon extends CreateRecord
{
    protected static string $resource = CouponResource::class;
}
