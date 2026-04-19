<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->string('source_channel')->default('web')->after('contact_phone');
            $table->string('cancel_reason')->nullable()->after('cancelled_at');
            $table->json('meta')->nullable()->after('cancel_reason');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropColumn([
                'source_channel',
                'cancel_reason',
                'meta',
            ]);
        });
    }
};
