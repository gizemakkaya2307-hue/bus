<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('email_verification_codes', function (Blueprint $table): void {
            $table->boolean('is_used')->default(false)->after('verified_at')->index();
        });

        DB::table('email_verification_codes')
            ->whereNotNull('verified_at')
            ->update(['is_used' => true]);
    }

    public function down(): void
    {
        Schema::table('email_verification_codes', function (Blueprint $table): void {
            $table->dropColumn('is_used');
        });
    }
};
