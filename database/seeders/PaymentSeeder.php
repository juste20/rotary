<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::with('mandates')->get();

        foreach ($users as $user) {

            // On prend le mandat le plus récent du membre
            $mandate = $user->mandates()
                            ->orderBy('start_date', 'desc')
                            ->first();

            // S'il n'a pas encore de mandat, on ne génère rien
            if (!$mandate) {
                continue;
            }

            // Nombre de paiements à générer (ex: 3 à 8 paiements)
            $paymentsCount = rand(3, 8);

            for ($i = 0; $i < $paymentsCount; $i++) {

                // Date aléatoire dans la période du mandat
                $paymentDate = Carbon::createFromTimestamp(
                    rand(
                        $mandate->start_date->timestamp,
                        min(now()->timestamp, $mandate->end_date->timestamp)
                    )
                );

                Payment::create([
                    'user_id'        => $user->id,
                    'mandate_id'     => $mandate->id,
                    'amount'         => rand(3000, 8000), // paiements partiels
                    'status'         => collect(['pending', 'completed', 'failed'])->random(),
                    'payment_method'=> collect(['cash', 'card', 'mobile'])->random(),
                    'payment_date'  => $paymentDate,
                    'month'          => $paymentDate->month,
                    'year'           => $paymentDate->year,
                    'description'    => 'Cotisation Rotary',
                ]);
            }
        }
    }
}
