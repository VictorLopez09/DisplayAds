<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ad_media', function (Blueprint $table) {
            //
            $table->dateTime('starts_at')->nullable()->after('duration_seconds');
            $table->dateTime('ends_at')->nullable()->after('starts_at');

            $table->time('daily_start_time')->nullable()->after('ends_at');
            $table->time('daily_end_time')->nullable()->after('daily_start_time');

            $table->json('weekdays')->nullable()->after('daily_end_time');

            $table->boolean('is_active')->default(true)->after('weekdays');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ad_media', function (Blueprint $table) {
            $table->dropColumn([
                'starts_at',
                'ends_at',
                'daily_start_time',
                'daily_end_time',
                'weekdays',
                'is_active',
            ]);
        });
    }
};
