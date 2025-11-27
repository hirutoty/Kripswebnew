<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // Create roles
        $adminRole = Role::create(['name' => 'ADMIN']);
        $pengirimRole = Role::create(['name' => 'PENGIRIM']);
        $administrasiRole = Role::create(['name' => 'ADMINISTRASI']);
        $operatorRole = Role::create(['name' => 'OPERATOR']);

        // Create users and assign roles
        $toty = User::create([
            'name' => 'Toty',
            'email' => 'toty@kripskuyy.com',
            'password' => Hash::make('password')
        ]);
        $toty->assignRole($adminRole);

        $maul = User::create([
            'name' => 'Maul',
            'email' => 'maul@kripskuyy.com',
            'password' => Hash::make('password')
        ]);
        $maul->assignRole($adminRole);

        $candra = User::create([
            'name' => 'Candra',
            'email' => 'candra@kripskuyy.com',
            'password' => Hash::make('password')
        ]);
        $candra->assignRole($pengirimRole);

        $zulin = User::create([
            'name' => 'Zulin',
            'email' => 'zulin@kripskuyy.com',
            'password' => Hash::make('password')
        ]);
        $zulin->assignRole($administrasiRole);

        $wiwin = User::create([
            'name' => 'Wiwin',
            'email' => 'wiwin@kripskuyy.com',
            'password' => Hash::make('password')
        ]);
        $wiwin->assignRole($operatorRole);
    }
}