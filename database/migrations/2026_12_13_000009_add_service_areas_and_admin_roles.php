<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('pin', 6)->unique();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::create('amc_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->text('description');
            $table->decimal('price', 10, 2)->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
        Schema::table('users', fn (Blueprint $table) => $table->string('admin_role')->default('owner'));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('admin_role'));
        Schema::dropIfExists('amc_plans');
        Schema::dropIfExists('service_areas');
    }
};
