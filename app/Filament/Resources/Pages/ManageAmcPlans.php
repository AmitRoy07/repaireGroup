<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\AmcPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAmcPlans extends ManageRecords
{
    protected static string $resource = AmcPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->slideOver()];
    }
}
