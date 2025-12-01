<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partner;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            ['name' => 'Rotary International', 'logo' => 'rotary.png', 'website' => 'https://www.rotary.org'],
            ['name' => 'District 9102', 'logo' => 'district9102.png', 'website' => 'https://www.district9102.org'],
            ['name' => 'Banque Partenaire', 'logo' => 'bank.png', 'website' => null],
        ];

        foreach ($partners as $p) {
            Partner::firstOrCreate(['name' => $p['name']], $p);
        }
    }
}
