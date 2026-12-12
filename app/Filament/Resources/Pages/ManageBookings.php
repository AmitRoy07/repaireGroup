<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\BookingResource;
use Filament\Resources\Pages\ManageRecords;

class ManageBookings extends ManageRecords
{
    protected static string $resource = BookingResource::class;
}
