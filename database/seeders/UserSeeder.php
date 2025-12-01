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
        // Récupération du rôle Admin
        $adminRole = Role::firstOrCreate([
            'slug' => 'admin'
        ], [
            'name' => 'Administrateur'
        ]);

        // Récupération du rôle Super Admin
        $superAdminRole = Role::firstOrCreate([
            'slug' => 'super-admin'
        ], [
            'name' => 'Super-Administrateur'
        ]);

        // Création du super administrateur
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@rotaryclub.org'],
            [
                'name' => 'Super Administrateur',
                'password' => Hash::make('password'),
                'phone' => '+22990000000',
            ]
        );

        // Attribution des rôles admin + super-admin
        $superAdmin->roles()->syncWithoutDetaching([
            $adminRole->id,
            $superAdminRole->id
        ]);
    }
}
