<?php

namespace App\Domain\Dashboard\CancelReasons\Pages;

use App\Domain\Dashboard\CancelReasons\CancelReasonResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCancelReason extends CreateRecord
{
    protected static string $resource = CancelReasonResource::class;
}

