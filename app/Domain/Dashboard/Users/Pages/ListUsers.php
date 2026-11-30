<?php

namespace App\Domain\Dashboard\Users\Pages;

use App\Domain\Dashboard\Users\UserResource;
use Filament\Resources\Pages\ListRecords;

/** Readers sign up on the website; the dashboard only lists and moderates them. */
class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;
}
