<?php

namespace App\Domain\Dashboard\CouponUsages\Pages;

use App\Domain\Dashboard\CouponUsages\CouponUsageResource;
use Filament\Resources\Pages\ListRecords;

class ListCouponUsages extends ListRecords
{
    protected static string $resource = CouponUsageResource::class;
}
