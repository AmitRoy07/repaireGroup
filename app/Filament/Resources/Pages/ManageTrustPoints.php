<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\TrustPointResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTrustPoints extends ManageRecords
{
    protected static string $resource = TrustPointResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->slideOver()];
    }
}
