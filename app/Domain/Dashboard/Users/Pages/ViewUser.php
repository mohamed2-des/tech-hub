<?php

namespace App\Domain\Dashboard\Users\Pages;

use App\Domain\Dashboard\Users\UserResource;
use Filament\Resources\Pages\ViewRecord;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;
}
