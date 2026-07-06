<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booked_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->string('seat_code'); // "E10"
            $table->timestamps();

            // satu kursi tidak boleh dipesan dua kali untuk schedule yang sama
            $table->unique(['schedule_id', 'seat_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booked_seats');
    }
};
