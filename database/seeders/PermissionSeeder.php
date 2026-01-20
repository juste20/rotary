<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Membres
            ['slug' => 'member.view', 'group' => 'membres'],
            ['slug' => 'member.create', 'group' => 'membres'],
            ['slug' => 'member.update', 'group' => 'membres'],
            ['slug' => 'member.delete', 'group' => 'membres'],

            // Articles / contenus
            ['slug' => 'article.create', 'group' => 'contenu'],
            ['slug' => 'article.update', 'group' => 'contenu'],
            ['slug' => 'article.delete', 'group' => 'contenu'],

            // Réunions & protocole
            ['slug' => 'meeting.manage', 'group' => 'protocole'],
            ['slug' => 'protocol.manage', 'group' => 'protocole'],

            // Finance
            ['slug' => 'finance.view', 'group' => 'finance'],
            ['slug' => 'finance.manage', 'group' => 'finance'],
            ['slug' => 'finance.export', 'group' => 'finance'],

            // Administration
            ['slug' => 'role.manage', 'group' => 'admin'],
            ['slug' => 'permission.manage', 'group' => 'admin'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                [
                    'name' => ucfirst(str_replace('.', ' ', $permission['slug'])),
                    'group' => $permission['group'],
                ]
            );
        }
    }
}
