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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('table_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->string('player_one_name')->default('Anonymous');
            $table->string('player_two_name')->default('Anonymous');
            $table->integer('duration_minuites');
            $table->dateTime('start_time');
            $table->dateTime('expected_end_time');
            $table->dateTime('actual_end_time');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
