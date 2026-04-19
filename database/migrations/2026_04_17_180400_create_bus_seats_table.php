<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bus_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')->constrained()->cascadeOnDelete();
            $table->string('seat_number', 10);
            $table->unsignedSmallInteger('seat_index');
            $table->unsignedSmallInteger('row_number');
            $table->string('column_code', 2);
            $table->unsignedBigInteger('adjacent_seat_id')->nullable()->index();
            $table->boolean('is_window')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['bus_id', 'seat_number']);
            $table->unique(['bus_id', 'seat_index']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bus_seats');
    }
};
