<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $home = DB::table('site_pages')->where('key', 'home')->first();
        if (! $home) {
            return;
        }

        $copy = json_decode($home->copy ?? '{}', true) ?: [];
        $banner = DB::table('banners')->where('active', true)->orderBy('position')->orderBy('id')->first();

        if ($banner) {
            $copy['hero_heading'] ??= $banner->title;
            $copy['hero_description'] = $banner->description;
            $label = trim($banner->cta_label ?: config('site_copy.home.banner_default_action'));
            $copy['hero_button_label'] ??= str_ends_with($label, '→') ? $label : $label.' →';
            $copy['hero_button_link'] ??= $banner->cta_link ?: '/services';
            if ($banner->image) {
                $copy['hero_image_description'] = $banner->title;
            }
        } elseif (! isset($copy['hero_heading'])) {
            $copy['hero_heading'] = trim(implode(' ', array_filter([
                $copy['hero_title'] ?? config('site_copy.home.hero_title'),
                $copy['hero_second_line'] ?? config('site_copy.home.hero_second_line'),
                $copy['hero_highlight'] ?? config('site_copy.home.hero_highlight'),
            ])));
            $copy['hero_button_label'] ??= $copy['find_a_service'] ?? config('site_copy.home.find_a_service');
        }

        $values = ['copy' => json_encode($copy, JSON_THROW_ON_ERROR)];
        if ($banner && $banner->image) {
            $values['page_image'] = $banner->image;
        }
        DB::table('site_pages')->where('key', 'home')->update($values);
    }

    public function down(): void
    {
        // Keep the consolidated content and the original banner records for recovery.
    }
};
