<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::create('enquiries', function (Blueprint $t) {
            $t->id();
            $t->string('type', 20)->index();
            $t->string('name', 100);
            $t->string('mobile', 10)->index();
            $t->string('email')->nullable();
            $t->string('company')->nullable();
            $t->text('message');
            $t->string('status', 20)->default('New')->index();
            $t->timestamps();
        });
        foreach (['banners', 'testimonials', 'faqs'] as $table) {
            Schema::create($table, function (Blueprint $t) use ($table) {
                $t->id();
                $t->boolean('active')->default(false)->index();
                $t->unsignedInteger('position')->default(0);
                if ($table === 'faqs') {
                    $t->foreignId('category_id')->nullable()->constrained()->restrictOnDelete();
                    $t->string('question');
                    $t->text('answer');
                } else {
                    $t->string('image')->nullable();
                    if ($table === 'banners') {
                        $t->string('title');
                        $t->text('description');
                        $t->string('cta_label')->nullable();
                        $t->string('cta_link')->nullable();
                    } else {
                        $t->string('name');
                        $t->text('review');
                        $t->unsignedTinyInteger('rating')->nullable();
                    }
                }
                $t->timestamps();
            });
        }
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('business_name')->default('Repair Group');
            foreach (['logo', 'phone', 'whatsapp', 'email', 'address', 'hours', 'areas', 'notification_email'] as $field) {
                $t->string($field)->nullable();
            }
            $t->json('social_links')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'faqs', 'testimonials', 'banners', 'enquiries'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
