<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageUsers;
use App\Filament\Resources\BookingResource;
use App\Filament\Resources\ServiceResource;
use App\Filament\Widgets\BookingOverview;
use App\Filament\Widgets\EnquiryTypeChart;
use App\Filament\Widgets\RequestTrends;
use App\Models\User;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EmployeePermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_module_permissions_are_enforced_on_routes_and_widgets(): void
    {
        $staff = User::factory()->create(['is_admin' => true, 'admin_role' => 'staff']);
        $staff->permissions = ['bookings_view', 'services_manage'];
        $staff->save();

        $this->actingAs($staff)->get('/admin/bookings')->assertOk();
        $this->get('/admin/services')->assertOk();
        $this->get('/admin/enquiries')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();
        $this->assertTrue($staff->hasModulePermission('bookings'));
        $this->assertFalse($staff->hasModulePermission('bookings', 'manage'));
        $this->assertTrue($staff->hasModulePermission('services'));
        $this->assertTrue($staff->hasModulePermission('services', 'manage'));
        $this->assertFalse(BookingResource::canEdit(new Booking));
        $this->assertTrue(ServiceResource::canEdit(new Service));
        $this->assertTrue(BookingOverview::canView());
        $this->assertFalse(EnquiryTypeChart::canView());
        $this->assertFalse(RequestTrends::canView());
    }

    public function test_super_admin_can_change_and_revoke_selected_permissions(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $staff = User::factory()->create(['is_admin' => true, 'admin_role' => 'staff']);
        $this->actingAs($owner);

        Livewire::test(ManageUsers::class)->callTableAction('edit', $staff, [
            'permissions' => ['enquiries_manage', 'site_pages_view'],
        ])->assertHasNoTableActionErrors();

        $this->assertEqualsCanonicalizing(['enquiries_manage', 'site_pages_view'], $staff->fresh()->permissions);
        $this->flushSession()->actingAs($staff->fresh())->get('/admin/enquiries')->assertOk();
        $this->get('/admin/bookings')->assertForbidden();
        $this->get('/admin/site-pages')->assertOk();
    }
}
