<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trust_points', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('icon', 30)->default('shield');
            $table->unsignedInteger('position')->default(0);
            $table->boolean('active')->default(false)->index();
            $table->timestamps();
        });

        foreach ([
            ['Verified Technicians', 'shield'],
            ['Genuine Spare Parts', 'gear'],
            ['On-Time Service', 'clock'],
            ['Home & Office Support', 'building'],
            ['Trusted & Rated', 'award'],
        ] as $position => [$title, $icon]) {
            DB::table('trust_points')->insert([
                'title' => $title, 'icon' => $icon, 'position' => $position,
                'active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('trust_points');
    }
};
