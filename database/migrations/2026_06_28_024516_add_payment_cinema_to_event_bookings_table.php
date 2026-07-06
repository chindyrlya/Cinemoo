<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_bookings', function (Blueprint $table) {
            $table->integer('studio_duration')->default(2)->after('cinema_preference'); // jam
            $table->unsignedInteger('total_price')->default(0)->after('studio_duration');
            $table->string('payment_proof')->nullable()->after('total_price'); // path foto
            $table->string('refund_bank')->nullable()->after('payment_proof');
            $table->string('refund_account_name')->nullable()->after('refund_bank');
            $table->string('refund_account_number')->nullable()->after('refund_account_name');
        });
    }

    public function down(): void
    {
        Schema::table('event_bookings', function (Blueprint $table) {
            $table->dropColumn([
                'studio_duration',
                'total_price',
                'payment_proof',
                'refund_bank',
                'refund_account_name',
                'refund_account_number',
            ]);
        });
    }
};