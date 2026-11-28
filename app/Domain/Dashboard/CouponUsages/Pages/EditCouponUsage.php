<?php

namespace App\Domain\Dashboard\CouponUsages\Pages;

use App\Domain\Dashboard\CouponUsages\CouponUsageResource;
use Filament\Resources\Pages\EditRecord;

class EditCouponUsage extends EditRecord
{
    protected static string $resource = CouponUsageResource::class;
}
