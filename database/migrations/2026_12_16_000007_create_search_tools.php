<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('search_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('sitemap_enabled')->default(true);
            $table->boolean('include_sitemap_in_robots')->default(true);
            $table->text('robots_rules')->nullable();
            $table->text('extra_paths')->nullable();
            $table->timestamps();
        });
        Schema::create('redirect_rules', function (Blueprint $table) {
            $table->id();
            $table->string('source')->unique();
            $table->string('destination');
            $table->unsignedSmallInteger('status')->default(301);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redirect_rules');
        Schema::dropIfExists('search_settings');
    }
};
