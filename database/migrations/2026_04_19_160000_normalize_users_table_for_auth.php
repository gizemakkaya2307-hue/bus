<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $userRoleId = $this->resolveRoleId(
            slug: UserRole::USER->value,
            name: 'Kullanıcı',
            description: 'Platformda bilet arayan ve satın alan son kullanıcı.',
        );

        $adminRoleId = $this->resolveRoleId(
            slug: UserRole::ADMIN->value,
            name: 'Admin',
            description: 'Yönetim paneline erişebilen sistem yöneticisi.',
        );

        DB::table('users')
            ->orderBy('id')
            ->get()
            ->each(function (object $user) use ($adminRoleId, $userRoleId): void {
                [$firstName, $lastName] = $this->splitName(
                    $user->first_name ?? null,
                    $user->last_name ?? null,
                    $user->name ?? null,
                );

                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'role_id' => $user->role_id ?: (($user->role ?? null) === UserRole::ADMIN->value ? $adminRoleId : $userRoleId),
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'name' => trim($firstName.' '.$lastName),
                        'phone' => $this->normalizePhone($user->phone ?? null, (int) $user->id),
                        'is_active' => ($user->status ?? null) === UserStatus::ACTIVE->value && $user->email_verified_at !== null,
                    ]);
            });

        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedBigInteger('role_id')->nullable(false)->change();
            $table->string('first_name')->nullable(false)->change();
            $table->string('last_name')->nullable(false)->change();
            $table->string('phone', 20)->nullable(false)->change();
            $table->boolean('is_active')->default(false)->change();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default(UserRole::USER->value)->after('phone');
        });

        DB::table('users')
            ->leftJoin('roles', 'roles.id', '=', 'users.role_id')
            ->select('users.id', 'roles.slug')
            ->orderBy('users.id')
            ->get()
            ->each(function (object $user): void {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'role' => $user->slug === UserRole::ADMIN->value
                            ? UserRole::ADMIN->value
                            : UserRole::USER->value,
                    ]);
            });

        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedBigInteger('role_id')->nullable()->change();
            $table->string('first_name')->nullable()->change();
            $table->string('last_name')->nullable()->change();
            $table->string('phone', 20)->nullable()->change();
        });
    }

    private function resolveRoleId(string $slug, string $name, string $description): int
    {
        DB::table('roles')->updateOrInsert(
            ['slug' => $slug],
            [
                'name' => $name,
                'description' => $description,
                'is_system' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ],
        );

        return (int) DB::table('roles')->where('slug', $slug)->value('id');
    }

    /**
     * @return array{0:string,1:string}
     */
    private function splitName(?string $firstName, ?string $lastName, ?string $fullName): array
    {
        $firstName = trim((string) $firstName);
        $lastName = trim((string) $lastName);

        if ($firstName !== '' && $lastName !== '') {
            return [$firstName, $lastName];
        }

        $parts = preg_split('/\s+/', trim((string) $fullName), 2) ?: [];

        return [
            $firstName !== '' ? $firstName : ($parts[0] ?? 'Kullanıcı'),
            $lastName !== '' ? $lastName : ($parts[1] ?? 'Hesabı'),
        ];
    }

    private function normalizePhone(?string $phone, int $userId): string
    {
        $normalizedPhone = preg_replace('/\D+/', '', (string) $phone);

        if ($normalizedPhone !== '') {
            return $normalizedPhone;
        }

        return '0500'.str_pad((string) $userId, 7, '0', STR_PAD_LEFT);
    }
};
