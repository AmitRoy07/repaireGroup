<?php

namespace Tests\Feature;

use App\Models\AmcPlan;
use App\Models\Banner;
use App\Models\SitePage;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\TrustPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BusinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_uses_the_configured_phone_and_booking_link(): void
    {
        $this->get('/')->assertOk()->assertSee('href="/contact"', false);
        Setting::create(['business_name' => 'Repair Group', 'phone' => '+919000000000']);

        $this->get('/')->assertOk()->assertSee('href="tel:+919000000000"', false)
            ->assertSee('class="header-actions"', false)->assertSee('Book a service');
    }

    public function test_homepage_uses_published_trust_points_and_first_review(): void
    {
        TrustPoint::create(['title' => 'Published benefit', 'icon' => 'shield', 'active' => true]);
        TrustPoint::create(['title' => 'Hidden benefit', 'icon' => 'clock', 'active' => false]);
        Testimonial::create(['name' => 'First reviewer', 'review' => 'First review', 'active' => true, 'position' => 1]);
        Testimonial::create(['name' => 'Later reviewer', 'review' => 'Later review', 'active' => true, 'position' => 2]);

        $this->get('/')->assertOk()->assertSee('Published benefit')->assertDontSee('Hidden benefit')
            ->assertSee('First review')->assertDontSee('Later review');
    }

    public function test_admin_authorization_requires_explicit_grant(): void
    {
        $user = User::factory()->create();
        $this->assertFalse($user->can('access-admin'));
        $user->fill(['is_admin' => true]);
        $this->assertFalse($user->can('access-admin'));
        $user->is_admin = true;
        $user->save();
        $this->assertTrue($user->fresh()->can('access-admin'));
    }

    public function test_public_pages_and_content_visibility(): void
    {
        $this->seed();
        foreach (['/', '/about', '/services', '/contact', '/amc', '/commercial', '/reviews'] as $path) {
            $this->get($path)->assertOk();
        }
        foreach (Category::all() as $category) {
            $this->get('/services/'.$category->slug)->assertOk();
        }
        Testimonial::create(['name' => 'Draft', 'review' => 'Private text']);
        Testimonial::create(['name' => 'Public', 'review' => 'Visible text', 'active' => true]);
        foreach (['/', '/reviews'] as $path) {
            $this->get($path)->assertSee('Visible text')->assertDontSee('Private text');
        }
        Setting::create(['phone' => '+919000000000', 'whatsapp' => '919000000000']);
        $this->get('/contact')->assertSee('tel:+919000000000')->assertSee('wa.me/919000000000');
        Faq::create(['question' => 'AC only question', 'answer' => 'answer', 'active' => true, 'category_id' => Category::whereSlug('ac')->firstOrFail()->id]);
        Banner::create(['title' => 'Test banner', 'description' => 'details', 'active' => true, 'cta_link' => 'javascript:bad']);
        SitePage::where('key', 'home')->update(['copy' => ['hero_heading' => 'Home heading', 'hero_button_link' => 'javascript:bad']]);
        $this->get('/')->assertSee('Home heading')->assertDontSee('Test banner')->assertDontSee('javascript:bad')->assertDontSee('AC only question');
        $this->get('/services/ac')->assertDontSee('AC only question');
    }

    public function test_enquiry_types_are_server_controlled(): void
    {
        $this->post('/enquiries/contact', [])->assertSessionHasErrors(['name', 'mobile', 'message']);
        $data = ['name' => 'Demo', 'mobile' => '9000000000', 'message' => 'Check availability', 'type' => 'bad', 'status' => 'Closed'];
        foreach (['amc', 'contact', 'commercial'] as $type) {
            $this->post('/enquiries/'.$type, $data)->assertRedirect('/'.$type.'#enquiry');
            $this->assertDatabaseHas('enquiries', ['type' => $type, 'status' => 'New']);
        }
        $this->post('/enquiries/invalid', $data)->assertNotFound();
        $this->assertDatabaseCount('enquiries', 3);
    }

    public function test_technician_photo_is_managed_from_business_settings(): void
    {
        $this->seed();
        Setting::create([
            'business_name' => 'Repair Group',
            'technician_image' => 'business/technician.jpg',
            'technician_image_alt' => 'Technician servicing an air conditioner',
        ]);

        foreach (['/services', '/services/ac'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('business/technician.jpg')
                ->assertSee('Technician servicing an air conditioner');
        }
    }

    public function test_service_area_check_and_amc_plan_publication(): void
    {
        $this->seed();
        ServiceArea::create(['name' => 'Central Kolkata', 'pin' => '700001', 'active' => true]);
        ServiceArea::create(['name' => 'Paused territory', 'pin' => '700002', 'active' => false]);
        AmcPlan::create(['name' => 'Published maintenance', 'description' => 'Seasonal visits', 'active' => true]);
        AmcPlan::create(['name' => 'Unpublished maintenance', 'description' => 'Draft', 'active' => false]);
        $this->get('/amc')->assertOk()->assertSee('Published maintenance')->assertDontSee('Unpublished maintenance');

        $url = '/book/'.Service::firstOrFail()->id;
        $booking = [
            'token' => (string) Str::uuid(), 'name' => 'Example',
            'mobile' => '9000000000', 'address' => 'Example address',
            'date' => today()->addDay()->toDateString(), 'slot' => '9 am – 12 pm',
        ];
        $this->post($url, $booking + ['pin' => '700002'])->assertSessionHasErrors('pin');
        $this->post($url, $booking + ['pin' => '700003'])->assertSessionHasErrors('pin');
        $this->post($url, $booking + ['pin' => '700001'])->assertRedirect('/confirmation');
        $this->assertDatabaseCount('bookings', 1);
    }
}
