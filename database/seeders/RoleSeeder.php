<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['slug' => 'super-admin', 'name' => 'Super-Administrateur'],
            ['slug' => 'president', 'name' => 'Président'],
            ['slug' => 'vice-president', 'name' => 'Vice-Président'],
            ['slug' => 'secretaire', 'name' => 'Secrétaire'],
            ['slug' => 'secretaire-adjoint', 'name' => 'Secrétaire adjoint'],
            ['slug' => 'tresorier', 'name' => 'Trésorier'],
            ['slug' => 'tresorier-adjoint', 'name' => 'Trésorier adjoint'],
            ['slug' => 'chef-protocole', 'name' => 'Chef de Protocole'],
            ['slug' => 'chef-protocole-adjoint', 'name' => 'Chef de Protocole adjoint'],
            ['slug' => 'president-commission', 'name' => 'Président de commission'],
            ['slug' => 'vice-president-commission', 'name' => 'Vice-président de commission'],
            ['slug' => 'past-president', 'name' => 'Past-Président'],
            ['slug' => 'membre', 'name' => 'Membre simple'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], ['name' => $role['name']]);
        }
    }
}
