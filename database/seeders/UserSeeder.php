<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Administrateur']
        );

        $superAdminRole = Role::firstOrCreate(
            ['slug' => 'super-admin'],
            ['name' => 'Super Administrateur']
        );

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@rotaryclub.org'],
            [
                'first_name' => 'Super',
                'last_name'  => 'Administrateur',
                'name'       => 'Super Administrateur',
                'password'   => Hash::make('password'),
                'phone'      => '+22990000000',
                'status'     => 'Actif',
                'is_active'  => true,
            ]
        );

        $superAdmin->roles()->syncWithoutDetaching([
            $adminRole->id,
            $superAdminRole->id,
        ]);
    }
}
