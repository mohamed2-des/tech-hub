<?php

namespace App\Domain\Dashboard\CouponUsages\Pages;

use App\Domain\Dashboard\CouponUsages\CouponUsageResource;
use Filament\Resources\Pages\ViewRecord;

class ViewCouponUsage extends ViewRecord
{
    protected static string $resource = CouponUsageResource::class;
}
