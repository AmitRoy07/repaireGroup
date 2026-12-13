<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appliances', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name', 100);
            $table->string('mobile', 10)->index();
            $table->string('name', 100);
            $table->string('brand', 100)->nullable();
            $table->string('model_number', 100)->nullable();
            $table->string('serial_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('appliance_id')->nullable()->constrained()->restrictOnDelete();
            $table->text('parts_replaced')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $table) => $table->dropConstrainedForeignId('appliance_id'));
        Schema::table('bookings', fn (Blueprint $table) => $table->dropColumn('parts_replaced'));
        Schema::dropIfExists('appliances');
    }
};
