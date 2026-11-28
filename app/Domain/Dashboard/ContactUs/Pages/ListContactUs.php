<?php

namespace App\Domain\Dashboard\ContactUs\Pages;

use App\Domain\Dashboard\ContactUs\ContactUsResource;
use Filament\Resources\Pages\ListRecords;

class ListContactUs extends ListRecords
{
    protected static string $resource = ContactUsResource::class;
}

