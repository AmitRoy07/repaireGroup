<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\SitePage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeBannerConsolidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_upgrade_keeps_the_first_active_banner_and_other_home_copy(): void
    {
        $home = SitePage::where('key', 'home')->firstOrFail();
        $home->update(['copy' => ['why_choose' => 'Our advantages']]);
        Banner::create(['title' => 'Later', 'description' => 'Later text', 'active' => true, 'position' => 2]);
        Banner::create([
            'title' => 'Current headline', 'description' => 'Current description',
            'cta_label' => 'Book now', 'cta_link' => '/services', 'image' => 'business/hero.jpg',
            'active' => true, 'position' => 0,
        ]);
        Banner::create(['title' => 'Duplicate', 'description' => 'Duplicate text', 'active' => true, 'position' => 0]);

        $migration = require database_path('migrations/2026_12_16_000005_consolidate_homepage_banner.php');
        $migration->up();
        $home->refresh();

        $this->assertSame('Current headline', $home->copy['hero_heading']);
        $this->assertSame('Current description', $home->copy['hero_description']);
        $this->assertSame('Book now →', $home->copy['hero_button_label']);
        $this->assertSame('business/hero.jpg', $home->page_image);
        $this->assertSame('Our advantages', $home->copy['why_choose']);
        $this->assertDatabaseCount('banners', 3);
        $this->get('/')->assertOk()->assertSee('Current headline')->assertDontSee('Duplicate text');
    }
}
