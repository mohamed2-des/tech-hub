<?php

namespace App\Domain\Dashboard\ContactUs\Pages;

use App\Domain\Dashboard\ContactUs\ContactUsResource;
use Filament\Resources\Pages\ViewRecord;

class ViewContactUs extends ViewRecord
{
    protected static string $resource = ContactUsResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Opening a message marks it read (and lowers the nav badge). This lives in mount(): the page
        // shows an infolist, so Filament never fills a form and mutateFormDataBeforeFill() never ran
        if (! $this->record->is_read) {
            $this->record->update(['is_read' => true]);
        }
    }
}
