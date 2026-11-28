<?php

namespace App\Domain\Dashboard\WithdrawalRequests\Pages;

use App\Domain\Dashboard\WithdrawalRequests\WithdrawalRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListWithdrawalRequests extends ListRecords
{
    protected static string $resource = WithdrawalRequestResource::class;
}
