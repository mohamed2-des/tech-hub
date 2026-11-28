<?php

namespace App\Domain\Dashboard\ContactUs\Pages;

use App\Domain\Dashboard\ContactUs\ContactUsResource;
use Filament\Resources\Pages\ViewRecord;

class ViewContactUs extends ViewRecord
{
    protected static string $resource = ContactUsResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Mark as read when viewing
        $this->record->update(['is_read' => true]);
        return $data;
    }
}

