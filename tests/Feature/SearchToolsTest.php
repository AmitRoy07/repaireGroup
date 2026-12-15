<?php

namespace Tests\Feature;

use App\Filament\Pages\SearchEngineSettings;
use App\Filament\Resources\Pages\ManageRedirectRules;
use App\Models\RedirectRule;
use App\Models\SearchSetting;
use App\Models\User;
use App\Services\SearchTools;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SearchToolsTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_save_search_settings_and_public_files_use_them(): void
    {
        $owner = User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']);
        $this->actingAs($owner);
        $this->get('/admin/search-engine-settings')->assertOk()->assertSee('Switch to light theme', false);
        Livewire::test(SearchEngineSettings::class)->fillForm([
            'sitemap_enabled' => true, 'include_sitemap_in_robots' => false,
            'robots_rules' => "User-agent: *\nDisallow: /private", 'extra_paths' => "/example\n/another",
        ])->call('save')->assertHasNoFormErrors();

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /private')->assertDontSee('Sitemap:');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/example')->assertSee('/another');
        SearchSetting::findOrFail(1)->update(['sitemap_enabled' => false]);
        $this->get('/sitemap.xml')->assertNotFound();
    }

    public function test_redirects_are_public_only_and_loops_are_rejected(): void
    {
        RedirectRule::create(['source' => '/old', 'destination' => '/services', 'status' => 301, 'active' => true]);
        $this->get('/old')->assertRedirect('/services')->assertStatus(301);
        $this->assertNotNull(SearchTools::redirectError('/services', '/old'));
        $this->assertNotNull(SearchTools::redirectError('/old', '/old'));
        $this->assertNotNull(SearchTools::redirectError('/admin', '/services'));
        $this->assertNotNull(SearchTools::redirectError('/old', '//example.com'));
        RedirectRule::where('source', '/old')->update(['active' => false]);
        $this->get('/old')->assertNotFound();
        $this->post('/old')->assertNotFound();
    }

    public function test_redirect_form_validates_paths_and_saves(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true, 'admin_role' => 'owner']));
        Livewire::test(ManageRedirectRules::class)->callAction('create', [
            'source' => '/old-service', 'destination' => '/services', 'status' => 302, 'active' => true,
        ])->assertHasNoActionErrors();
        $this->get('/old-service')->assertRedirect('/services')->assertStatus(302);
        Livewire::test(ManageRedirectRules::class)->callAction('create', [
            'source' => '/bad', 'destination' => 'https://example.com', 'status' => 301, 'active' => true,
        ])->assertHasActionErrors(['destination']);
    }

    public function test_staff_cannot_manage_search_settings_without_owner_access(): void
    {
        $staff = User::factory()->create(['is_admin' => true, 'admin_role' => 'staff']);
        $this->actingAs($staff)->get('/admin/search-engine-settings')->assertForbidden();
        $this->get('/admin/redirect-rules')->assertForbidden();
    }
}
