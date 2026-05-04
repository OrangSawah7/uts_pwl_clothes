<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Permission (Izin)
        Permission::firstOrCreate(['name' => 'view clothes']);
        Permission::firstOrCreate(['name' => 'edit clothes']);
        Permission::firstOrCreate(['name' => 'create clothes']);
        Permission::firstOrCreate(['name' => 'delete clothes']);

        // 2. Buat Role dan Berikan Permission

        // Manager: Bisa semua (CRUD)
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo(Permission::all());

        // Staff: Hanya bisa Edit dan View
        $staffRole = Role::firstOrCreate(['name' => 'staff']);
        $staffRole->givePermissionTo(['view clothes', 'edit clothes']);

        // Guest: Hanya bisa View
        $guestRole = Role::firstOrCreate(['name' => 'guest']);
        $guestRole->givePermissionTo('view clothes');

        // 3. Buat User Contoh dan Hubungkan dengan Role

        // User Manager
        $manager = User::firstOrCreate([
            'name' => 'Manager Toko',
            'email' => 'manager@clothes.com',
            'password' => Hash::make('password'),
        ]);
        $manager->assignRole($managerRole);

        // User Staff
        $staff = User::firstOrCreate([
            'name' => 'Staff Toko',
            'email' => 'staff@clothes.com',
            'password' => Hash::make('password'),
        ]);
        $staff->assignRole($staffRole);

        // User Guest
        $guest = User::firstOrCreate([
            'name' => 'Guest User',
            'email' => 'guest@example.com',
            'password' => Hash::make('password'),
        ]);
        $guest->assignRole($guestRole);
    }
}
