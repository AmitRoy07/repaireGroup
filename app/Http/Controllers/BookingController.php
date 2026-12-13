<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Services\OwnerNotification;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    const SLOTS = [9 => '9 am – 12 pm', 12 => '12 pm – 3 pm', 15 => '3 pm – 6 pm'];

    private function remainingSlots(): array
    {
        $now = now();

        return array_filter(self::SLOTS, fn ($hour) => $now->hour < $hour, ARRAY_FILTER_USE_KEY);
    }

    public function create(Service $service)
    {
        abort_unless($service->active && $service->category->active, 404);

        return view('book', ['service' => $service, 'slots' => self::SLOTS, 'remaining' => $this->remainingSlots(), 'token' => (string) Str::uuid()]);
    }

    public function store(Request $request, OwnerNotification $notifications, Service $service)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100', 'mobile' => ['required', 'regex:/^[6-9][0-9]{9}$/D'],
            'email' => 'nullable|email|max:200', 'address' => 'required|string|max:500', 'pin' => ['required', 'regex:/^[1-9][0-9]{5}$/D'],
            'date' => 'required|date_format:Y-m-d|after_or_equal:today', 'slot' => ['required', Rule::in($request->input('date') === today()->toDateString() ? $this->remainingSlots() : self::SLOTS)],
            'instructions' => 'nullable|string|max:1000', 'token' => 'required|uuid',
        ], ['slot.in' => 'Please select a future time slot.']);
        try {
            $booking = DB::transaction(function () use ($service, $data) {
                $current = Service::whereKey($service->id)->whereActive(true)->lockForUpdate()->firstOrFail();
                $current->category()->whereActive(true)->lockForUpdate()->firstOrFail();
                if (Booking::whereToken($data['token'])->exists()) {
                    abort(409, 'Request already received.');
                }

                return $current->bookings()->create($data + ['service_name' => $current->name, 'price' => $current->amount(), 'starting_from' => $current->starting_from, 'reference' => 'RG-'.strtoupper(Str::random(12))]);
            }, attempts: 3);
        } catch (UniqueConstraintViolationException $exception) {
            if (Booking::whereToken($data['token'])->exists()) {
                abort(409, 'Request already received.');
            }
            throw $exception;
        }
        $notifications->send('booking', $booking->reference);
        $notifications->confirm($booking->email, 'booking', $booking->reference);
        $request->session()->put('booking_id', $booking->id);

        return redirect('/confirmation');
    }

    public function show(Request $request)
    {
        return view('confirmation', ['booking' => Booking::findOrFail($request->session()->get('booking_id'))]);
    }
}
