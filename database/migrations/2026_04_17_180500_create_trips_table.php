<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bus_id')->constrained()->cascadeOnDelete();
            $table->foreignId('origin_city_id')->constrained('cities')->cascadeOnDelete();
            $table->foreignId('destination_city_id')->constrained('cities')->cascadeOnDelete();
            $table->dateTime('departure_at');
            $table->dateTime('arrival_at');
            $table->unsignedInteger('duration_minutes');
            $table->decimal('price', 10, 2);
            $table->string('status')->default('active')->index();
            $table->string('boarding_point')->nullable();
            $table->string('dropping_point')->nullable();
            $table->timestamps();

            $table->index(['origin_city_id', 'destination_city_id', 'departure_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
