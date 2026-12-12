<?php

namespace Database\Seeders;

use App\Http\Controllers\BookingController;
use App\Models\Booking;
use App\Models\Enquiry;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('Dashboard fixtures are for local and testing environments.');
        }

        $services = Service::whereActive(true)->whereHas('category', fn ($query) => $query->whereActive(true))->orderBy('id')->get();
        if ($services->isEmpty()) {
            throw new \RuntimeException('Seed the service catalogue first.');
        }

        DB::transaction(function () use ($services) {
            for ($number = 1; $number <= 80; $number++) {
                $service = $services[($number - 1) % $services->count()];
                $created = now()->subDays(($number * 17 + intdiv($number, 8)) % 28);
                $status = ['Completed', 'Completed', 'Confirmed', 'Pending', 'Cancelled'][$number % 5];

                Booking::firstOrCreate(['reference' => sprintf('DEMO-RG-%04d', $number)], [
                    'token' => sprintf('00000000-0000-4000-8000-%012d', $number),
                    'service_id' => $service->id,
                    'service_name' => $service->name,
                    'price' => $service->amount(),
                    'starting_from' => $service->starting_from,
                    'name' => sprintf('Demo Customer %02d', $number),
                    'mobile' => sprintf('000000%04d', $number),
                    'email' => "booking-$number@example.invalid",
                    'address' => 'Demo address, Kolkata',
                    'pin' => '700001',
                    'date' => ($status === 'Completed' ? $created->copy()->addDay() : today()->addDays(1 + $number % 7))->toDateString(),
                    'slot' => array_values(BookingController::SLOTS)[$number % 3],
                    'status' => $status,
                    'created_at' => $created,
                ]);
            }

            for ($number = 1; $number <= 20; $number++) {
                Enquiry::firstOrCreate(['email' => "enquiry-$number@example.invalid"], [
                    'type' => ['contact', 'amc', 'commercial'][$number % 3],
                    'name' => sprintf('Demo Enquirer %02d', $number),
                    'mobile' => sprintf('000001%04d', $number),
                    'company' => $number % 3 === 2 ? 'Demo Office' : null,
                    'message' => 'Fictional enquiry for dashboard testing.',
                    'status' => ['New', 'Contacted', 'Closed'][intdiv($number, 3) % 3],
                    'created_at' => now()->subDays(($number * 11) % 25),
                ]);
            }
        });
    }
}
