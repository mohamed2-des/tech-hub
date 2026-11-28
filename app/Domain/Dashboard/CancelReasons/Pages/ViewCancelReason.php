<?php

namespace App\Domain\Dashboard\CancelReasons\Pages;

use App\Domain\Dashboard\CancelReasons\CancelReasonResource;
use Filament\Resources\Pages\ViewRecord;

class ViewCancelReason extends ViewRecord
{
    protected static string $resource = CancelReasonResource::class;
}

