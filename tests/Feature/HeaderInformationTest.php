<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\SitePage;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_information_uses_published_ratings_and_shared_copy(): void
    {
        Setting::create(['business_name' => 'Repair Group', 'areas' => 'Kolkata service area']);
        SitePage::where('key', 'shared')->update(['copy' => ['topbar_support_label' => 'Support desk']]);
        Testimonial::create(['name' => 'A', 'review' => 'Good', 'rating' => 5, 'active' => true]);
        Testimonial::create(['name' => 'B', 'review' => 'Fine', 'rating' => 3, 'active' => true]);
        Testimonial::create(['name' => 'C', 'review' => 'Draft', 'rating' => 1, 'active' => false]);

        $this->get('/')->assertOk()->assertSee('Kolkata service area')->assertSee('Support desk')
            ->assertSee('Customer rating 4.0')->assertSee('(2 reviews)');

        SitePage::where('key', 'shared')->update(['copy' => ['hide_header_information' => true]]);
        $this->get('/')->assertOk()->assertDontSee('Customer rating 4.0');
    }
}
