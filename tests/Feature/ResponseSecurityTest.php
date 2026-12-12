<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResponseSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_private_pages_and_errors_cannot_be_cached_or_embedded(): void
    {
        foreach (['/admin', '/admin/login', '/confirmation'] as $path) {
            $response = $this->get($path);
            $response->assertHeader('X-Frame-Options', 'DENY')
                ->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'no-referrer')
                ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
            $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        }

        $this->actingAs(User::factory()->create())->get('/admin/bookings')
            ->assertForbidden()->assertHeader('X-Frame-Options', 'DENY');

        $this->get('/')->assertOk()->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_enquiry_throttle_applies_across_enquiry_types(): void
    {
        foreach (['contact', 'amc', 'commercial', 'contact', 'amc'] as $type) {
            $this->post('/enquiries/'.$type)->assertSessionHasErrors('name');
        }

        $this->post('/enquiries/commercial')->assertTooManyRequests();
        $this->assertDatabaseCount('enquiries', 0);
    }
}
