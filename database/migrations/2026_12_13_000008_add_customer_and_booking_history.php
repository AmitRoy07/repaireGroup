<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('mobile', 10)->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->timestamps();
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->constrained()->restrictOnDelete();
            $table->index('customer_id');
        });
        Schema::create('booking_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->index('booking_id');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->timestamp('created_at');
        });

        DB::table('bookings')->chunkByIdDesc(250, function ($bookings) {
            foreach ($bookings as $booking) {
                DB::table('customers')->insertOrIgnore([
                    'mobile' => $booking->mobile,
                    'name' => $booking->name,
                    'email' => $booking->email,
                    'created_at' => $booking->created_at,
                    'updated_at' => $booking->updated_at,
                ]);
                $customerId = DB::table('customers')->where('mobile', $booking->mobile)->value('id');
                DB::table('bookings')->where('id', $booking->id)->update(['customer_id' => $customerId]);
                DB::table('booking_status_histories')->insert([
                    'booking_id' => $booking->id,
                    'to_status' => $booking->status,
                    'created_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_status_histories');
        Schema::table('bookings', fn (Blueprint $table) => $table->dropConstrainedForeignId('customer_id'));
        Schema::dropIfExists('customers');
    }
};
