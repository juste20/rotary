<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Protocole;
use App\Models\User;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $protocoles = Protocole::all();
        $users = User::all();

        // Sécurité : s’il n’y a rien à lier
        if ($protocoles->isEmpty() || $users->isEmpty()) {
            return;
        }

        foreach ($protocoles as $protocole) {

            // Nombre max de membres par réunion (ex: 5)
            $max = min(5, $users->count());

            // Si aucun utilisateur, on passe
            if ($max === 0) {
                continue;
            }

            // Tirage aléatoire (entre 1 et max)
            $randomCount = $max >= 2 ? rand(2, $max) : 1;

            foreach ($users->random($randomCount) as $user) {

                Attendance::create([
                    'protocole_id' => $protocole->id,
                    'user_id'      => $user->id,
                    'status'       => collect(['present', 'absent', 'excused'])->random(),
                ]);
            }
        }
    }
}
