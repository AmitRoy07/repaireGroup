<?php

namespace App\Services;

use App\Models\Service;

class PricingService
{
    public function snapshot(Service $service): array
    {
        return [
            'service_name' => $service->name,
            'price' => $service->amount(),
            'starting_from' => $service->starting_from,
        ];
    }
}
