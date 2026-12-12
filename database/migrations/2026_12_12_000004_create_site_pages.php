<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_pages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('copy')->nullable();
            $table->string('seo_title', 120)->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->string('social_image')->nullable();
            $table->boolean('indexable')->default(true);
            $table->timestamps();
        });

        DB::table('site_pages')->insert(array_map(
            fn ($key) => ['key' => $key],
            ['home', 'categories', 'services', 'about', 'amc', 'commercial', 'contact', 'reviews', 'book', 'confirmation', 'shared'],
        ));

        Schema::table('categories', function (Blueprint $table) {
            $table->string('social_image')->nullable();
            $table->boolean('indexable')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $table) => $table->dropColumn(['social_image', 'indexable']));
        Schema::dropIfExists('site_pages');
    }
};
