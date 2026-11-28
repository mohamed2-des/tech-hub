<?php

namespace App\Domain\Dashboard\Banners\Pages;

use App\Domain\Dashboard\Banners\BannerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBanner extends CreateRecord
{
    protected static string $resource = BannerResource::class;
}
