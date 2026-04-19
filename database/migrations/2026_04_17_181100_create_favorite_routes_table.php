<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorite_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('origin_city_id')->constrained('cities')->cascadeOnDelete();
            $table->foreignId('destination_city_id')->constrained('cities')->cascadeOnDelete();
            $table->string('label')->nullable();
            $table->unsignedInteger('search_count')->default(0);
            $table->dateTime('last_used_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'origin_city_id', 'destination_city_id'], 'favorite_routes_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorite_routes');
    }
};
