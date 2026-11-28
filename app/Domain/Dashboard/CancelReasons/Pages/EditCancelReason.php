<?php

namespace App\Domain\Dashboard\CancelReasons\Pages;

use App\Domain\Dashboard\CancelReasons\CancelReasonResource;
use Filament\Resources\Pages\EditRecord;

class EditCancelReason extends EditRecord
{
    protected static string $resource = CancelReasonResource::class;
}

