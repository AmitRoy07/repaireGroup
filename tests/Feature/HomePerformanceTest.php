<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HomePerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_responsive_images_and_does_not_load_service_records(): void
    {
        $this->seed();
        $queries = [];
        DB::listen(function ($event) use (&$queries) {
            $queries[] = strtolower($event->sql);
        });

        $this->get('/')->assertOk()
            ->assertSee('home-lineup-800.webp', false)
            ->assertSee('home-compact-400.webp', false)
            ->assertSee('svg class="las site-icon"', false);

        $this->assertEmpty(array_filter($queries, fn ($sql) => preg_match('/from ["`]?services["`]?\b/', $sql)));
        $this->assertCount(1, array_filter($queries, fn ($sql) => preg_match('/from ["`]?settings["`]?\b/', $sql)));
    }
}
