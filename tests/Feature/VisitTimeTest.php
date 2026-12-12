<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class VisitTimeTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_future_start_times_are_accepted(): void
    {
        $this->seed();
        $this->travelTo(today()->setTime(12, 0));
        $url = '/book/'.Service::firstOrFail()->id;
        $data = [
            'name' => 'Test', 'address' => 'Sample', 'mobile' => '9000000000',
            'pin' => '700001', 'token' => (string) Str::uuid(), 'date' => today()->toDateString(),
        ];
        foreach (['9 am – 12 pm', '12 pm – 3 pm'] as $slot) {
            $this->post($url, $data + ['slot' => $slot])->assertSessionHasErrors('slot');
        }
        $this->assertDatabaseCount('bookings', 0);
        $this->post($url, $data + ['slot' => '3 pm – 6 pm'])->assertRedirect('/confirmation');
        $this->travelTo(today()->setTime(15, 0));
        $this->get($url)->assertSee('min="'.today()->addDay()->toDateString().'"', false);
    }
}
