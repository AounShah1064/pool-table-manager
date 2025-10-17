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
        Schema::create('tables', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->enum('status', ['vacant', 'occupied', 'overdue']);
            $table->unsignedBigInteger('active_booking_id')->nullable();

            //linking this table's column to the booking table id
            $table->foreign('active_booking_id')
                  ->references('id')
                  ->on('bookings')
                  ->onDelete('set null');
                  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
