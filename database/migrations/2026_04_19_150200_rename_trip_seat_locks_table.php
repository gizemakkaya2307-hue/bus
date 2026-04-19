<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('trip_seat_locks') && ! Schema::hasTable('seat_locks')) {
            Schema::rename('trip_seat_locks', 'seat_locks');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('seat_locks') && ! Schema::hasTable('trip_seat_locks')) {
            Schema::rename('seat_locks', 'trip_seat_locks');
        }
    }
};
