<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\User;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $events = Event::all();
        $users = User::all();

        foreach ($events as $event) {

            // Nombre maximum possible (pas plus de 5, pas plus du total)
            $max = min(5, $users->count());

            // Si aucun utilisateur, on passe
            if ($max === 0) {
                continue;
            }

            // Si 1 seul utilisateur, pas de tirage entre 2 et X
            $randomCount = $max >= 2 ? rand(2, $max) : 1;

            foreach ($users->random($randomCount) as $user) {
                Attendance::create([
                    'user_id' => $user->id,
                    'event_id' => $event->id,
                    'status' => collect(['present', 'absent', 'excused'])->random(),
                    'check_in_time' => now()->subHours(rand(1, 24)),
                ]);
            }
        }
    }
}
