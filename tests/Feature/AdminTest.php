<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageSitePages;
use App\Filament\Resources\Pages\ManageBookings;
use App\Filament\Resources\Pages\ManageCategories;
use App\Filament\Resources\Pages\ManageEnquiries;
use App\Filament\Resources\Pages\ManageServices;
use App\Filament\Resources\Pages\ManageSettings;
use App\Filament\Resources\Pages\ManageTechnicians;
use App\Filament\Resources\Pages\ManageTestimonials;
use App\Filament\Resources\Pages\ManageTrustPoints;
use App\Filament\Resources\Pages\ManageUsers;
use App\Filament\Resources\SettingResource;
use App\Filament\Widgets\RecentBookings;
use App\Filament\Widgets\RecentEnquiries;
use App\Models\Appliance;
use App\Models\SitePage;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Service;
use App\Models\Technician;
use App\Models\User;
use Database\Seeders\DashboardDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): void
    {
        $this->seed();
        $user = User::factory()->create(['is_admin' => true]);
        $this->actingAs($user);
    }

    public function test_dashboard_shows_only_the_latest_five_submissions_by_creation_time(): void
    {
        $this->owner();
        $this->seed(DashboardDemoSeeder::class);

        foreach ([
            RecentBookings::class => Booking::class,
            RecentEnquiries::class => Enquiry::class,
        ] as $widget => $model) {
            $expected = $model::latest('created_at')->latest('id')->take(5)->get();
            $component = Livewire::test($widget)->assertCanSeeTableRecords($expected, inOrder: true);
            $this->assertCount(5, $component->instance()->getTableRecords());
        }
    }

    public function test_owner_provisioning(): void
    {
        $password = Str::random(30);
        $this->artisan('repair:admin')->expectsQuestion('Administrator name', 'Owner')->expectsQuestion('Email address', 'owner@example.invalid')->expectsQuestion('Password (at least 14 characters)', $password)->expectsQuestion('Confirm password', $password)->assertSuccessful();
        $user = User::firstOrFail();
        $this->assertTrue($user->can('access-admin'));
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_admin_access(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/bookings')->assertForbidden();
        $this->owner();
        foreach (['', '/categories', '/services', '/bookings', '/enquiries', '/site-pages', '/testimonials', '/trust-points', '/settings', '/profile'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
        $this->get('/admin/faqs')->assertNotFound();
        $this->get('/admin/banners')->assertForbidden();
    }

    public function test_publication(): void
    {
        $this->owner();
        foreach ([
            [ManageCategories::class, 'categories', ['name' => 'Test item', 'slug' => 'test-item', 'summary' => 'Description']],
            [ManageServices::class, 'services', ['name' => 'Example', 'slug' => 'example', 'summary' => 'Description', 'category_id' => Category::first()->id, 'price' => 120, 'offer_price' => 80]],
            [ManageTestimonials::class, 'testimonials', ['name' => 'Test only', 'review' => 'Demo review', 'rating' => 4]],
            [ManageTrustPoints::class, 'trust_points', ['title' => 'Test benefit', 'icon' => 'shield']],
            [ManageSettings::class, 'settings', ['business_name' => 'Demo Company', 'phone' => '9000000000']],
        ] as [$page,$table,$data]) {
            Livewire::test($page)->callAction('create', $data)->assertHasNoActionErrors();
            $this->assertDatabaseHas($table, $data);
        }
        $this->assertFalse(SettingResource::canCreate());
    }

    public function test_uploads_and_settings(): void
    {
        $this->owner();
        Storage::fake('public');
        $file = UploadedFile::fake()->createWithContent('sample.jpg', file_get_contents(public_path('service.jpg')));
        $home = SitePage::where('key', 'home')->firstOrFail();
        Livewire::test(ManageSitePages::class)->callTableAction('edit', $home, ['page_image' => $file])->assertHasNoActionErrors();
        $svg = UploadedFile::fake()->createWithContent('invalid.svg', '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"></svg>');
        Livewire::test(ManageSitePages::class)->callTableAction('edit', $home, ['page_image' => $svg])
            ->assertHasActionErrors();

        $home->refresh();
        $this->assertNotEmpty($home->page_image);
        Storage::disk('public')->assertExists($home->page_image);
        $this->get('/')->assertSee($home->page_image);
        Livewire::test(ManageSettings::class)->callAction('create', ['business_name' => 'Test org', 'social_links' => ['Demo' => 'https://example.org']])->assertHasNoActionErrors();
        $this->get('/')->assertSee('https://example.org');
    }

    public function test_appliance_history_limits_links_to_the_booking_customer(): void
    {
        $this->get('/admin/appliances')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/appliances')->assertForbidden();
        $this->owner();
        $this->seed(DashboardDemoSeeder::class);
        $booking = Booking::firstOrFail();
        $otherBooking = Booking::latest('id')->firstOrFail();

        $appliance = Appliance::create([
            'name' => 'Kitchen refrigerator', 'customer_name' => $booking->name, 'mobile' => $booking->mobile,
        ]);
        $otherAppliance = Appliance::create([
            'name' => 'Freezer', 'customer_name' => $otherBooking->name, 'mobile' => $otherBooking->mobile,
        ]);

        Livewire::test(ManageBookings::class)
            ->callTableAction('edit', $booking, ['appliance_id' => $otherAppliance->id])
            ->assertHasTableActionErrors(['appliance_id']);
        $this->assertNull($booking->fresh()->appliance_id);

        Livewire::test(ManageBookings::class)
            ->callTableAction('edit', $booking, ['appliance_id' => $appliance->id, 'parts_replaced' => 'Thermostat'])
            ->assertHasNoTableActionErrors();
        $this->assertSame('Thermostat', $appliance->bookings()->sole()->parts_replaced);

        $this->get('/admin/appliances')->assertOk()->assertSee('Kitchen refrigerator');
        $this->get('/admin/bookings?'.http_build_query(['filters' => ['appliance' => ['value' => $appliance->id]]]))
            ->assertOk()->assertSee($booking->reference)->assertDontSee($otherBooking->reference);
    }

    public function test_admin_can_assign_only_active_technicians_and_preserve_existing_assignments(): void
    {
        $this->get('/admin/technicians')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/technicians')->assertForbidden();
        $this->owner();
        $this->seed(DashboardDemoSeeder::class);
        $booking = Booking::firstOrFail();

        Livewire::test(ManageTechnicians::class)
            ->callAction('create', data: ['name' => 'Demo Technician', 'phone' => '9000000000', 'specialization' => 'AC', 'active' => true])
            ->assertHasNoActionErrors();
        $technician = Technician::sole();
        $this->get('/admin/technicians')->assertOk()->assertSee('Demo Technician');
        Livewire::test(ManageBookings::class)
            ->callTableAction('edit', $booking, ['technician_id' => $technician->id])
            ->assertHasNoTableActionErrors();
        $this->assertSame($technician->id, $booking->fresh()->technician_id);

        $technician->update(['active' => false]);
        $unassigned = Booking::latest('id')->firstOrFail();
        Livewire::test(ManageBookings::class)
            ->callTableAction('edit', $unassigned, ['technician_id' => $technician->id])
            ->assertHasTableActionErrors(['technician_id']);
        $this->assertNull($unassigned->fresh()->technician_id);

        Livewire::test(ManageBookings::class)
            ->callTableAction('edit', $booking, ['notes' => 'Existing assignment'])
            ->assertHasNoTableActionErrors();
        $this->assertSame($technician->id, $booking->fresh()->technician_id);
        Livewire::test(ManageBookings::class)
            ->callTableAction('edit', $booking, ['technician_id' => null])
            ->assertHasNoTableActionErrors();
        $this->assertNull($booking->fresh()->technician_id);
    }

    public function test_customer_records_status_audit_and_owner_only_reporting(): void
    {
        $this->owner();
        $owner = auth()->user();
        $service = Service::firstOrFail();
        $this->post('/book/'.$service->id, [
            'token' => (string) Str::uuid(), 'name' => 'Repeat customer', 'mobile' => '9000000000',
            'address' => 'Example address', 'pin' => '700001', 'date' => today()->addDay()->toDateString(),
            'slot' => '9 am – 12 pm',
        ])->assertRedirect('/confirmation');

        $booking = Booking::sole();
        $this->assertSame('Repeat customer', $booking->customer->name);
        $this->assertSame('Pending', $booking->statusHistory()->sole()->to_status);
        Livewire::test(ManageBookings::class)->callTableAction('edit', $booking, ['status' => 'In progress'])
            ->assertHasNoTableActionErrors();
        $this->assertDatabaseHas('booking_status_histories', [
            'booking_id' => $booking->id, 'user_id' => $owner->id, 'from_status' => 'Pending', 'to_status' => 'In progress',
        ]);
        $this->get('/admin/customers')->assertOk()->assertSee('Repeat customer');
        $this->get('/admin/users')->assertOk();
        Livewire::test(ManageBookings::class)->callAction('exportBookings')->assertFileDownloaded('booking-report.csv');

        Livewire::test(ManageUsers::class)
            ->callAction('create', data: [
                'name' => 'Operations staff', 'email' => 'staff@example.test',
                'password' => 'local-test-password', 'is_admin' => true,
                'permissions' => ['bookings_manage', 'enquiries_manage', 'customers_manage', 'appliances_manage'],
            ])->assertHasNoActionErrors();
        $staff = User::whereEmail('staff@example.test')->firstOrFail();
        $this->assertSame('staff', $staff->admin_role);
        $this->flushSession()->actingAs($staff)->get('/admin/bookings')->assertOk();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();
        Livewire::test(ManageBookings::class)->assertActionHidden('exportBookings');

        $this->flushSession()->actingAs($owner);
        Livewire::test(ManageUsers::class)->callTableAction('edit', $staff, ['is_admin' => false])
            ->assertHasNoTableActionErrors();
        $this->assertFalse($staff->fresh()->is_admin);
        $this->flushSession()->actingAs($staff->fresh())->get('/admin/bookings')->assertForbidden();
        $this->flushSession()->actingAs($owner);
        Livewire::test(ManageUsers::class)->callTableAction('edit', $staff, ['is_admin' => true])
            ->assertHasNoTableActionErrors();
        $this->assertTrue($staff->fresh()->is_admin);
        $this->flushSession()->actingAs($staff->fresh())->get('/admin/bookings')->assertOk();
    }

    public function test_updates(): void
    {
        $this->owner();
        $service = Service::first();
        Livewire::test(ManageServices::class)->callTableAction('edit', $service, ['price' => 750, 'offer_price' => 760])->assertHasTableActionErrors(['offer_price']);
        Livewire::test(ManageServices::class)->callTableAction('edit', $service, ['price' => 750, 'offer_price' => 700])->assertHasNoTableActionErrors();
        $this->assertEquals(700, $service->fresh()->amount());
        $enquiry = Enquiry::create(['type' => 'amc', 'name' => 'Test', 'mobile' => '9000000000', 'message' => 'Test']);
        Livewire::test(ManageEnquiries::class)->callTableAction('edit', $enquiry, ['status' => 'Contacted'])->assertHasNoTableActionErrors();
        $this->assertSame('Contacted', $enquiry->fresh()->status);
        $booking = $service->bookings()->create(['service_name' => 'Example', 'price' => 499, 'reference' => 'RG-EXAMPLE', 'token' => (string) Str::uuid(), 'name' => 'Test', 'mobile' => '9000000000', 'address' => 'Demo', 'pin' => '700001', 'date' => today()->addDay()->toDateString(), 'slot' => '9 am – 12 pm', 'starting_from' => true]);
        Livewire::test(ManageBookings::class)->searchTable('RG-EXAMPLE')->assertCanSeeTableRecords([$booking])->callTableAction('edit', $booking, ['status' => 'Confirmed', 'notes' => 'Test', 'price' => 1])->assertHasNoTableActionErrors();
        Livewire::test(ManageBookings::class)->filterTable('category', $service->category_id)->filterTable('appointment', ['date' => $booking->date])->filterTable('status', 'Confirmed')->assertCanSeeTableRecords([$booking])->filterTable('status', 'Cancelled')->assertCanNotSeeTableRecords([$booking]);
        $this->assertSame('Confirmed', $booking->fresh()->status);
        $this->assertEquals(499, $booking->fresh()->price);
        $this->get('/admin')->assertOk()->assertSee('RG-EXAMPLE');
    }
}
