<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // INV/20260617/QC9LQB
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->string('seats');                     // "E10,E11" (disimpan sebagai string gabungan)
            $table->unsignedTinyInteger('ticket_count');
            $table->unsignedInteger('total_price');
            $table->string('payment_method')->nullable(); // QRIS, GoPay, OVO, BCA Virtual Account
            $table->enum('status', ['pending', 'paid', 'expired'])->default('pending');
            $table->string('ticket_code')->unique();      // CM-9TCTM0Q7
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
