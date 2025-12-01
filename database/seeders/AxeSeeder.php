<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Axe;

class AxeSeeder extends Seeder
{
    public function run(): void
    {
        $axes = [
            [
                'title' => 'Paix, prévention et résolution des conflits',
                'description' => 'Promouvoir la paix et prévenir les conflits à travers l’éducation, le dialogue et la médiation.',
            ],
            [
                'title' => 'Prévention et traitement des maladies',
                'description' => 'Lutter contre les maladies en soutenant les soins médicaux, la vaccination et la recherche.',
            ],
            [
                'title' => 'Eau, assainissement et hygiène',
                'description' => 'Améliorer l’accès à l’eau potable et aux infrastructures sanitaires.',
            ],
            [
                'title' => 'Santé de la mère et de l’enfant',
                'description' => 'Réduire la mortalité maternelle et infantile en améliorant l’accès aux soins.',
            ],
            [
                'title' => 'Alphabétisation et éducation de base',
                'description' => 'Encourager l’éducation pour tous en soutenant les systèmes éducatifs.',
            ],
            [
                'title' => 'Développement économique local',
                'description' => 'Stimuler l’économie locale en aidant les entrepreneurs et en créant des emplois.',
            ],
            [
                'title' => 'Environnement',
                'description' => 'Protéger l’environnement, reboiser et lutter contre les changements climatiques.',
            ],
        ];

        foreach ($axes as $axe) {
            Axe::firstOrCreate(['title' => $axe['title']], $axe);
        }
    }
}
