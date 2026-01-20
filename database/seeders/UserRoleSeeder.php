<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $defaultRole = Role::where('slug', 'membre')->first();
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        $allRoles = Role::all();

        User::all()->each(function ($user) use ($defaultRole, $superAdminRole, $allRoles) {

            // Si l'utilisateur est super-admin
            if ($user->hasRole('super-admin')) {
                $user->roles()->syncWithoutDetaching($allRoles->pluck('id'));
                return;
            }

            // Sinon, si pas de rôle, on lui attache le rôle par défaut
            if ($user->roles()->count() === 0 && $defaultRole) {
                $user->roles()->attach($defaultRole->id);
            }
        });
    }
}
