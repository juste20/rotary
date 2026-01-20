<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            'Président',
            'Président élu / Président désigné',
            'Vice-président',
            'Secrétaire',
            'Trésorier',
            'Directeur / Chef de commission',
            'Commission des projets humanitaires / service communautaire',
            'Commission jeunesse / programmes éducatifs',
            'Commission relations publiques / communication',
            'Commission collecte de fonds',
            'Commission international / partenariats',
            'Responsable protocole / maître de cérémonie',
            'Responsable événements / organisateur de projets',
            'Responsable logistique / matériel',
            'Responsable accueil / relations membres',
            'Membre simple / Rotarien actif',
            'Past-président'
        ];

        foreach ($positions as $name) {
            Position::firstOrCreate(['name' => $name]);
        }
    }
}
