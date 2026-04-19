<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('notification_logs') && ! Schema::hasTable('notifications')) {
            Schema::rename('notification_logs', 'notifications');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('notifications') && ! Schema::hasTable('notification_logs')) {
            Schema::rename('notifications', 'notification_logs');
        }
    }
};
