<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_pages')->insert([
            ['key' => 'owner_email', 'indexable' => false],
            ['key' => 'customer_email', 'indexable' => false],
        ]);
    }

    public function down(): void
    {
        DB::table('site_pages')->whereIn('key', ['owner_email', 'customer_email'])->delete();
    }
};
