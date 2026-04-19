<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recent_searches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('origin_city_id')->constrained('cities')->cascadeOnDelete();
            $table->foreignId('destination_city_id')->constrained('cities')->cascadeOnDelete();
            $table->date('travel_date');
            $table->unsignedTinyInteger('passenger_count')->default(1);
            $table->dateTime('last_searched_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recent_searches');
    }
};
