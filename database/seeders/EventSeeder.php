<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['Réunion Statutaire', 'Discussion mensuelle des affaires du club.'],
            ['Assemblée de Club ', 'Planification des activités annuelles du club.'],
            ['Action ', 'Toutes activités de service communautaire.'],
            ['Camaraderie ', 'Événement social et causerie pour renforcer les liens entre membres.'],
            ['Rotary Conférence annuelle', 'Réunion des membres Rotary pour plan stratégique.'],
            ['Journée Santé Communautaire', 'Sensibilisation à la santé publique locale.'],
            ['Soirée Gala de Bienfaisance', 'Levée de fonds pour projets communautaires.'],
            ['Autre', 'Activité diverse liée aux objectifs du Rotary.'],
            ];

        foreach ($events as [$title, $description]) {
            Event::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'location' => collect(['Cotonou', 'Porto-Novo', 'Parakou'])->random(),
                'start_date' => now()->addDays(rand(1, 30)),
                'end_date' => now()->addDays(rand(31, 60)),
                'description' => $description,
                'status' => collect(['upcoming', 'ongoing', 'completed'])->random(),
            ]);
        }
    }
}
