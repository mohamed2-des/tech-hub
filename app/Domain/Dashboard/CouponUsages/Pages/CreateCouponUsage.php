<?php

namespace App\Domain\Dashboard\CouponUsages\Pages;

use App\Domain\Dashboard\CouponUsages\CouponUsageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCouponUsage extends CreateRecord
{
    protected static string $resource = CouponUsageResource::class;
}
