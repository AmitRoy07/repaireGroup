<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['categories', 'services'] as $name) {
            Schema::create($name, function (Blueprint $t) use ($name) {
                $t->id();
                $t->string('name');
                $t->string('slug')->unique();
                $t->string('summary');
                $t->text('description')->nullable();
                $t->string('image')->nullable();
                $t->unsignedInteger('position')->default(0);
                $t->boolean('active')->default(true)->index();
                if ($name === 'services') {
                    $t->foreignId('category_id')->constrained()->restrictOnDelete();
                    $t->decimal('price', 10, 2);
                    $t->decimal('offer_price', 10, 2)->nullable();
                    $t->boolean('starting_from')->default(false);
                    foreach (['inclusions', 'exclusions', 'warranty'] as $field) {
                        $t->text($field)->nullable();
                    }
                } else {
                    foreach (['banner', 'types', 'seo_title', 'seo_description'] as $field) {
                        $t->string($field)->nullable();
                    }
                }
                $t->timestamps();
            });
        }
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_id')->constrained()->restrictOnDelete();
            $t->string('reference')->unique();
            $t->uuid('token')->unique();
            $t->string('service_name');
            $t->decimal('price', 10, 2);
            $t->boolean('starting_from');
            $t->string('name');
            $t->string('mobile', 10)->index();
            $t->string('email')->nullable();
            $t->text('address');
            $t->string('pin', 6);
            $t->date('date')->index();
            $t->string('slot');
            $t->text('instructions')->nullable();
            $t->string('status')->default('Pending')->index();
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['bookings', 'services', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
