<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\ManageSitePages;
use App\Models\Category;
use App\Models\SitePage;
use App\Models\User;
use App\Services\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_optional_sections_can_be_hidden_while_booking_form_remains(): void
    {
        SitePage::where('key', 'home')->firstOrFail()->update(['copy' => [
            'layout' => [['type' => 'pathways', 'hidden' => true]],
        ]]);
        SitePage::where('key', 'book')->firstOrFail()->update(['copy' => [
            'layout_groups' => ['booking' => [['type' => 'form', 'hidden' => true]]],
        ]]);

        $content = app(\App\Services\SiteContent::class);
        $this->assertNotContains('pathways', array_column($content->layoutSections('home'), 'type'));
        $this->assertContains('form', array_column($content->layoutSections('book', 'booking'), 'type'));
        $this->get('/')->assertOk()->assertDontSee('class="wrap service-pathways', false);
    }

    public function test_admin_reorders_builtin_sections_and_inserts_copy(): void
    {
        $this->seed();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(ManageSitePages::class)->callTableAction('edit', SitePage::where('key', 'categories')->firstOrFail(), [
            'copy' => ['layout' => [
                ['type' => 'catalogue'],
                ['type' => 'text', 'heading' => 'Prepare your appliance', 'body' => 'Have the model number ready.'],
                ['type' => 'banner'],
            ]],
        ])->assertHasNoTableActionErrors();

        $this->get('/services')->assertOk()->assertSeeInOrder([
            'id="services"', 'Prepare your appliance', 'class="page-banner"',
        ], false);

        Livewire::test(ManageSitePages::class)->callTableAction('edit', SitePage::where('key', 'services')->firstOrFail(), [
            'copy' => ['layout_groups' => ['results' => [
                ['type' => 'prices'], ['type' => 'information'],
            ]]],
        ])->assertHasNoTableActionErrors();
        $this->get('/services/ac')->assertOk()->assertSeeInOrder([
            'class="service-results__list"', 'class="service-results__aside"',
        ], false);
    }

    public function test_admin_can_publish_a_custom_page_and_link_to_it(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(ManageSitePages::class)->callAction('create', [
            'key' => 'visit-preparation',
            'copy' => ['title' => 'Prepare for the visit', 'sections' => [['heading' => 'Before we arrive', 'body' => 'Clear the path to the appliance.']]],
            'published' => true,
            'indexable' => true,
        ])->assertHasNoActionErrors();

        $this->get('/pages/visit-preparation')->assertOk()->assertSeeText('Clear the path to the appliance.');
        $this->get('/sitemap.xml')->assertSee('/pages/visit-preparation');
        $shared = SitePage::where('key', 'shared')->firstOrFail();
        Livewire::test(ManageSitePages::class)->callTableAction('edit', $shared, [
            'copy' => ['header_custom' => true, 'header_links' => [
                ['label' => 'Visit preparation', 'url' => '/pages/visit-preparation'],
            ], 'booking_destination' => '/services/ac'],
        ])->assertHasNoTableActionErrors();

        $this->get('/')->assertOk()->assertSee('href="/pages/visit-preparation"', false)
            ->assertSee('class="btn" href="/services/ac"', false);
        SitePage::where('key', 'page:visit-preparation')->firstOrFail()->update(['published' => false]);
        $this->get('/pages/visit-preparation')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/pages/visit-preparation');
    }

    public function test_cms_images_policy_sections_and_email_copy_render(): void
    {
        SitePage::where('key', 'about')->firstOrFail()->update(['page_image' => 'business/about.jpg']);
        SitePage::where('key', 'shared')->firstOrFail()->update(['social_image' => 'business/share.jpg']);
        SitePage::where('key', 'privacy_policy')->firstOrFail()->update(['copy' => ['sections' => [
            ['heading' => 'Second section', 'body' => 'Second policy paragraph'],
            ['heading' => 'First section', 'body' => 'First policy paragraph'],
        ]]]);
        SitePage::where('key', 'customer_email')->firstOrFail()->update(['copy' => [
            'subject' => 'Received :reference', 'body' => 'Thanks for your :kind request.',
            'brand_background' => '#123456',
            'layout' => [['type' => 'reference'], ['type' => 'heading'], ['type' => 'message'], ['type' => 'privacy']],
        ]]);

        $this->get('/about')->assertOk()->assertSee('business/about.jpg')->assertSee('business/share.jpg');
        $this->get('/privacy-policy')->assertOk()->assertSeeTextInOrder(['Second section', 'First section']);

        $mail = new \App\Mail\RequestConfirmation('booking', 'RG-TEST');
        $this->assertSame('Received RG-TEST', $mail->envelope()->subject);
        $html = $mail->render();
        $this->assertStringContainsString('Thanks for your booking request.', $html);
        $this->assertStringContainsString('background:#123456;', $html);
        $this->assertLessThan(strpos($html, 'Thank you for contacting us'), strpos($html, 'RG-TEST'));
    }

    public function test_templates_have_nonempty_copy_defaults(): void
    {
        $files = File::allFiles(resource_path('views'));
        $keys = [];
        foreach ($files as $file) {
            preg_match_all("/site_copy\('([^']+)', '([^']+)'\)/", $file->getContents(), $matches, PREG_SET_ORDER);
            foreach ($matches as $match) {
                $keys[] = $match[1].'.'.$match[2];
            }
        }
        foreach (['contact', 'commercial', 'amc'] as $type) {
            $keys[] = 'shared.enquiry_heading_'.$type;
        }
        foreach (array_unique($keys) as $key) {
            $this->assertNotEmpty(config('site_copy.'.$key), $key);
        }
    }

    public function test_public_metadata_and_booking_instructions_survive_admin_changes(): void
    {
        $this->seed();
        SitePage::where('key', 'home')->firstOrFail()->update(['copy' => [
            'step_1_description' => 'First step',
            'details_before_a_request_copy' => 'See your service details before booking.',
        ]]);
        $this->get('/')->assertSee('See your service details before booking.')->assertDontSee('First step');
        $titles = [];
        foreach (SiteContent::PATHS as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertMatchesRegularExpression('/<meta name="description" content="[^"]{20,}">/', $html);
            $this->assertSame(1, preg_match('/<title>([^<]+)<\/title>/', $html, $matches));
            $titles[] = $matches[1];
        }
        $this->assertSame($titles, array_unique($titles));
        $this->get('/commercial')->assertSee('/services/office-ac');
        Category::whereSlug('office-ac')->update(['active' => false]);
        $this->get('/commercial')->assertDontSee('/services/office-ac');
    }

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
        // This test changes the environment to production while using the test host.
        $this->withoutMiddleware(\Illuminate\Http\Middleware\TrustHosts::class);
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
