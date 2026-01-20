<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'super-admin' => Permission::all(),

            'president' => [
                'member.*',
                'article.*',
                'finance.view',
                'meeting.manage',
            ],

            'secretaire' => [
                'member.*',
                'article.*',
                'meeting.manage',
            ],

            'tresorier' => [
                'finance.*',
            ],

            'chef-protocole' => [
                'protocol.manage',
                'meeting.manage',
            ],

            'membre' => [
                'member.view',
            ],
        ];

        $inheritance = [
            'vice-president' => 'president',
            'secretaire-adjoint' => 'secretaire',
            'tresorier-adjoint' => 'tresorier',
            'chef-protocole-adjoint' => 'chef-protocole',
            'vice-president-commission' => 'president-commission',
        ];

        // Attribution des permissions aux rôles principaux
        foreach ($map as $roleSlug => $permissions) {
            $role = Role::where('slug', $roleSlug)->first();
            if (! $role) continue;

            $permissionIds = Permission::where(function ($q) use ($permissions) {
                foreach ($permissions as $permission) {
                    $q->orWhere('slug', 'like', str_replace('*', '%', $permission));
                }
            })->pluck('id');

            $role->permissions()->sync($permissionIds);
        }

        // Héritage des permissions pour les adjoints / vice
        foreach ($inheritance as $childSlug => $parentSlug) {
            $child = Role::where('slug', $childSlug)->first();
            $parent = Role::where('slug', $parentSlug)->first();

            if (! $child || ! $parent) continue;

            $child->permissions()->sync(
                $parent->permissions->pluck('id')
            );
        }
    }
}
