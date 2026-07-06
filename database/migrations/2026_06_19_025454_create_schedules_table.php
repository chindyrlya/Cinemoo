<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cinema_id')->constrained()->cascadeOnDelete();
            $table->date('show_date');
            $table->time('show_time');
            $table->string('studio_label')->default('Studio 1'); // "Studio 1"
            $table->string('studio_type')->default('Reguler 2D'); // "Reguler 2D"
            $table->unsignedInteger('price')->default(45000);     // harga per tiket reguler
            $table->unsignedInteger('vip_price')->default(75000); // harga per tiket VIP
            $table->timestamps();

            $table->unique(['movie_id', 'cinema_id', 'show_date', 'show_time'], 'schedule_unique_slot');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
