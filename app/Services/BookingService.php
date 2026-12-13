<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    public function __construct(private PricingService $pricing) {}

    public function create(Service $service, array $data): Booking
    {
        try {
            return DB::transaction(function () use ($service, $data): Booking {
                $current = Service::whereKey($service->id)->whereActive(true)->lockForUpdate()->firstOrFail();
                $current->category()->whereActive(true)->lockForUpdate()->firstOrFail();
                abort_if(Booking::whereToken($data['token'])->exists(), 409, 'Request already received.');

                $customer = Customer::firstOrCreate(
                    ['mobile' => $data['mobile']],
                    ['name' => $data['name'], 'email' => $data['email'] ?? null],
                );

                $booking = $current->bookings()->create($data + $this->pricing->snapshot($current) + [
                    'customer_id' => $customer->id,
                    'reference' => 'RG-'.strtoupper(Str::random(12)),
                    'status' => BookingStatus::Pending->value,
                ]);

                $booking->statusHistory()->create(['to_status' => $booking->status]);

                return $booking;
            }, attempts: 3);
        } catch (UniqueConstraintViolationException $exception) {
            abort_if(Booking::whereToken($data['token'])->exists(), 409, 'Request already received.');

            throw $exception;
        }
    }

    public function update(Booking $booking, array $data, User $actor): Booking
    {
        return DB::transaction(function () use ($booking, $data, $actor): Booking {
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $prior = $locked->status;
            $locked->fill(array_intersect_key($data, array_flip(['status', 'appliance_id', 'technician_id', 'parts_replaced', 'notes'])));
            $locked->saveOrFail();

            if ($prior !== $locked->status) {
                $locked->statusHistory()->create([
                    'from_status' => $prior,
                    'to_status' => $locked->status,
                    'user_id' => $actor->id,
                ]);
            }

            return $locked;
        }, attempts: 3);
    }
}
