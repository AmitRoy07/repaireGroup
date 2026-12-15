<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->json('permissions')->nullable());

        // Preserve the four modules available to existing employees before this upgrade.
        DB::table('users')->where('admin_role', 'staff')->update([
            'permissions' => json_encode(['bookings_manage', 'enquiries_manage', 'customers_manage', 'appliances_manage'], JSON_THROW_ON_ERROR),
        ]);
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('permissions'));
    }
};
