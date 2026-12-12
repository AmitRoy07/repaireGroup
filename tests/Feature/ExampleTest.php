<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_and_booking(): void
    {
        $this->seed();
        $this->get('/')->assertOk()->assertSee('Air conditioner');
        $this->get('/services/ac')->assertOk()->assertSee('AC General Service');
        $s = Service::firstOrFail();
        $url = '/book/'.$s->id;
        $this->get($url)->assertOk();
        $this->get('/confirmation')->assertNotFound();
        $this->post($url, [])->assertSessionHasErrors(['name', 'mobile', 'pin', 'date']);
        $data = ['token' => (string) Str::uuid(), 'name' => 'Test', 'mobile' => '9000000000', 'address' => 'Demo', 'pin' => '700001', 'date' => today()->addDay()->toDateString(), 'slot' => '9 am – 12 pm', 'price' => 1];
        $this->post($url, $data)->assertRedirect('/confirmation');
        $this->post($url, $data)->assertStatus(409);
        $b = Booking::sole();
        $s->update(['price' => 999, 'active' => false]);
        $this->assertEquals(499, $b->fresh()->price);
        $this->get('/confirmation')->assertOk()->assertSee($b->reference);
        $this->post($url, $data)->assertNotFound();
        $this->get($url)->assertNotFound();
    }
}
