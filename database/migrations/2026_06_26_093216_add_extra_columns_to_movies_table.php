<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->string('director')->nullable()->after('rating');
            $table->string('writer')->nullable()->after('director');
            $table->string('production')->nullable()->after('writer');
            $table->text('cast')->nullable()->after('production');
        });
    }

    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropColumn(['director', 'writer', 'production', 'cast']);
        });
    }
};