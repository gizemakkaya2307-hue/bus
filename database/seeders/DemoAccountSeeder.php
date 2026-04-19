<?php

namespace Database\Seeders;

use App\Enums\UserStatus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();
        $userRole = Role::query()->where('slug', 'user')->firstOrFail();

        // Admin
        // Admin
        User::query()->updateOrCreate(
            ['email' => 'admin@otobus.com'],
            [
                'role_id' => $adminRole->id,
                'first_name' => 'Sistem',
                'last_name' => 'Yöneticisi',
                'name' => 'Sistem Yöneticisi',
                'phone' => '05321234567',
                'status' => UserStatus::ACTIVE,
                'is_active' => true,
                'email_verified_at' => now(),
                'activation_completed_at' => now(),
                'password' => Hash::make('Admin123!'),
            ],
        );

        // Doğrulanmış kullanıcı
        User::query()->updateOrCreate(
            ['email' => 'kullanici@otobus.com'],
            [
                'role_id' => $userRole->id,
                'first_name' => 'Demo',
                'last_name' => 'Kullanıcı',
                'name' => 'Demo Kullanıcı',
                'phone' => '05551234567',
                'status' => UserStatus::ACTIVE,
                'is_active' => true,
                'email_verified_at' => now(),
                'activation_completed_at' => now(),
                'password' => Hash::make('User123!'),
            ],
        );

        // Doğrulanmamış
        User::query()->updateOrCreate(
            ['email' => 'bekleyen@otobus.com'],
            [
                'role_id' => $userRole->id,
                'first_name' => 'Bekleyen',
                'last_name' => 'Kullanıcı',
                'name' => 'Bekleyen Kullanıcı',
                'phone' => '05661234567',
                'status' => UserStatus::PENDING_VERIFICATION,
                'is_active' => false,
                'password' => Hash::make('Pending123!'),
            ],
        );

        // Örnek yolcu
        User::factory()->create([
            'first_name' => 'Örnek',
            'last_name' => 'Yolcu',
            'name' => 'Örnek Yolcu',
            'email' => 'ornek.yolcu@otobus.com',
            'phone' => '05443332211',
        ]);

        // Kullanıcı (doğrulanmış)
        User::query()->updateOrCreate(
            ['email' => 'kullanici@otobus.com'],
            [
                'role_id' => $userRole->id,
                'first_name' => 'Demo',
                'last_name' => 'Kullanıcı',
                'name' => 'Demo Kullanıcı',
                'phone' => '05551234567',
                'status' => UserStatus::ACTIVE,
                'is_active' => true,
                'email_verified_at' => now(),
                'activation_completed_at' => now(),
                'password' => Hash::make('User123!'),
            ],
        );

        // Doğrulanmamış kullanıcı
        User::query()->updateOrCreate(
            ['email' => 'bekleyen@otobus.com'],
            [
                'role_id' => $userRole->id,
                'first_name' => 'Bekleyen',
                'last_name' => 'Kullanıcı',
                'name' => 'Bekleyen Kullanıcı',
                'phone' => '05661234567',
                'status' => UserStatus::PENDING_VERIFICATION,
                'is_active' => false,
                'password' => Hash::make('Pending123!'),
            ],
        );

        // Örnek yolcu
        User::factory()->create([
            'first_name' => 'Örnek',
            'last_name' => 'Yolcu',
            'name' => 'Örnek Yolcu',
            'email' => 'ornek.yolcu@otobus.com',
            'phone' => '05443332211',
        ]);
    }
}

