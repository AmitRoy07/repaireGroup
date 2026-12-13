<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\CustomerResource;
use Filament\Resources\Pages\ManageRecords;

class ManageCustomers extends ManageRecords
{
    protected static string $resource = CustomerResource::class;
}
