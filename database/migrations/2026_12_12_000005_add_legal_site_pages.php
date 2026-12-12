<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_pages')->insert([
            ['key' => 'privacy_policy'],
            ['key' => 'terms_and_conditions'],
        ]);
    }

    public function down(): void
    {
        DB::table('site_pages')->whereIn('key', ['privacy_policy', 'terms_and_conditions'])->delete();
    }
};
