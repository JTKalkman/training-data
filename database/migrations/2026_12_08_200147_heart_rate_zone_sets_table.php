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
        Schema::create('heart_rate_zone_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('resting_heart_rate');
            $table->unsignedSmallInteger('aerobic_threshold_bpm');
            $table->unsignedSmallInteger('anaerobic_threshold_bpm');
            $table->unsignedSmallInteger('max_heart_rate');
            $table->string('source'); // 'default' or 'custom'
            $table->string('scheme'); // EG: polar_heart_rate_zones_5
            $table->timestamps();

            $table->unique([
                'user_id',
                'resting_heart_rate',
                'aerobic_threshold_bpm',
                'anaerobic_threshold_bpm',
                'max_heart_rate',
                'scheme'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heart_rate_zone_sets');
    }
};
