<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessTest extends TestCase
{
    use RefreshDatabase;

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
        $this->get('/')->assertSee('Test banner')->assertDontSee('javascript:bad')->assertDontSee('AC only question');
        $this->get('/services/ac')->assertSee('AC only question');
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
}
