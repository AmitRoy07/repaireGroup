<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageSitePages;
use App\Models\Category;
use App\Models\SitePage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_copy_and_seo_changes_render_and_are_escaped(): void
    {
        $this->get('/admin/site-pages')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create())->get('/admin/site-pages')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $page = SitePage::where('key', 'about')->firstOrFail();
        Livewire::test(ManageSitePages::class)->callTableAction('edit', $page, [
            'copy' => ['appliance_care_for_homes_and_workplaces' => '<example>Updated heading</example>'],
            'seo_title' => 'About our Kolkata repair service',
            'seo_description' => 'A custom description.',
            'indexable' => false,
        ])->assertHasNoTableActionErrors();

        $this->get('/about?source=demo')->assertOk()
            ->assertSee('<example>Updated heading</example>')
            ->assertDontSee('<example>Updated heading</example>', false)
            ->assertSee('<title>About our Kolkata repair service</title>', false)
            ->assertSee('content="A custom description."', false)
            ->assertSee('href="'.config('app.url').'/about"', false)
            ->assertSee('noindex,nofollow');
        $this->get('/sitemap.xml')->assertDontSee('/about');
    }

    public function test_category_and_page_indexing_controls_apply_to_sitemap(): void
    {
        $this->seed();
        Category::whereSlug('ac')->update(['indexable' => false, 'seo_title' => 'AC SEO title', 'social_image' => 'business/ac.jpg']);
        $this->get('/sitemap.xml')->assertDontSee('/services/ac')->assertSee('/services/tv');
        $this->app->detectEnvironment(fn () => 'production');
        $this->get('/robots.txt')->assertSee('Sitemap: '.config('app.url').'/sitemap.xml');
        $this->get('/services/ac')->assertOk()->assertSee('AC SEO title')->assertSee('/storage/business/ac.jpg')->assertSee('noindex,nofollow');
        $this->get('/services/tv')->assertOk()->assertDontSee('noindex,nofollow');
        SitePage::where('key', 'services')->update(['indexable' => false]);
        $this->get('/sitemap.xml')->assertDontSee('/services/tv');
    }
}
