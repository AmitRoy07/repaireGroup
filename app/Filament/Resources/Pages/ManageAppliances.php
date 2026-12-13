<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\ApplianceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAppliances extends ManageRecords
{
    protected static string $resource = ApplianceResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->slideOver()];
    }
}
