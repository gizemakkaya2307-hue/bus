<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bus_seat_id')->constrained('bus_seats')->cascadeOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('identity_number', 11);
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->string('gender', 10);
            $table->string('seat_number', 10);
            $table->decimal('fare_amount', 10, 2);
            $table->timestamps();

            $table->unique(['booking_id', 'bus_seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_passengers');
    }
};
