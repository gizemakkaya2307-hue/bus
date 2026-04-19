<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::query()->updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Yönetim paneline erişebilen sistem yöneticisi.',
                'is_system' => true,
            ],
        );

        Role::query()->updateOrCreate(
            ['slug' => 'user'],
            [
                'name' => 'Kullanıcı',
                'description' => 'Platformda bilet arayan ve satın alan son kullanıcı.',
                'is_system' => true,
            ],
        );
    }
}
