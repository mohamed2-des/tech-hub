<?php

namespace App\Domain\Dashboard\CancelReasons\Pages;

use App\Domain\Dashboard\CancelReasons\CancelReasonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCancelReasons extends ListRecords
{
    protected static string $resource = CancelReasonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

