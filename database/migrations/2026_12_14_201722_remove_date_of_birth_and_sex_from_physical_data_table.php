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
        Schema::table('physical_data', function (Blueprint $table) {
            $table->dropColumn('date_of_birth');
            $table->dropColumn('sex');

            $table->index('user_id'); // keeps the FK satisfied
            $table->dropUnique(['user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('physical_data', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable();
            $table->string('sex')->nullable();

            $table->unique(['user_id']); // Only works if no user has more than one row.
        });
    }
};
