<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_seat_locks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bus_seat_id')->constrained('bus_seats')->cascadeOnDelete();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('passenger_gender', 10)->nullable();
            $table->dateTime('expires_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['trip_id', 'bus_seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_seat_locks');
    }
};
