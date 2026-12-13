<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing', 'demo'])) {
            return;
        }
        if (app()->environment('demo') && Category::exists()) {
            return;
        }

        foreach ([
            'ac' => ['Air conditioner', 'Split & window AC', ['AC General Service' => 499, 'AC Cooling Problem' => 299, 'AC Gas Charging' => 2499, 'AC Installation' => 1499, 'AC Uninstallation' => 799]],
            'refrigerator' => ['Refrigerator', 'Fridges & deep freezers'],
            'washing-machine' => ['Washing machine', 'Front & top load'],
            'microwave' => ['Microwave oven', 'Solo, grill & convection'],
            'geyser' => ['Geyser', 'Instant & storage heaters'],
            'tv' => ['Television', 'LED & smart TVs'],
            'office-ac' => ['Commercial HVAC', 'Office AC, VRF & VRV'],
        ] as $slug => $data) {
            $c = Category::firstOrCreate(['slug' => $slug], ['name' => $data[0], 'summary' => $data[1]]);
            foreach ($data[2] ?? [$data[0].' inspection' => 349] as $name => $price) {
                $c->services()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'summary' => $data[1], 'price' => $price, 'starting_from' => true]);
            }
        }
        $this->call(PreviewContentSeeder::class);
    }
}
