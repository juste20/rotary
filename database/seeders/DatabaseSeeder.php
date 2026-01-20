<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            RolePermissionSeeder::class,
            PermissionSeeder::class,
            UserRoleSeeder::class,
            UserSeeder::class,
            PostSeeder::class,
            ActionSeeder::class,
            InvoiceSeeder::class,
            PaymentSeeder::class,
            EventSeeder::class,
            AttendanceSeeder::class,
            MediaSeeder::class,
            PartnerSeeder::class,
            AxeSeeder::class,


        ]);
    }
}
