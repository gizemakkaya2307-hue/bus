<?php

use App\Enums\UserStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('role_id')->nullable()->after('id')->constrained('roles')->nullOnDelete();
            $table->string('first_name')->nullable()->after('role_id');
            $table->string('last_name')->nullable()->after('first_name');
            $table->boolean('is_active')->default(false)->after('email_verified_at')->index();
        });

        DB::table('users')->orderBy('id')->get()->each(function (object $user): void {
            $nameParts = preg_split('/\s+/', trim((string) ($user->name ?? '')), 2) ?: [];
            $firstName = $nameParts[0] ?? 'Kullanıcı';
            $lastName = $nameParts[1] ?? 'Hesap';

            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'is_active' => ($user->status ?? null) === UserStatus::ACTIVE->value && $user->email_verified_at !== null,
                ]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn(['first_name', 'last_name', 'is_active']);
        });
    }
};
