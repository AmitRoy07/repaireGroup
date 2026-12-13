<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'faq_image')) {
                $table->string('faq_image')->nullable();
            }

            if (! Schema::hasColumn('settings', 'faq_image_alt')) {
                $table->string('faq_image_alt')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['faq_image', 'faq_image_alt'],
                fn (string $column): bool => Schema::hasColumn('settings', $column),
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
