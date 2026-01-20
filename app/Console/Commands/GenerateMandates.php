<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Mandate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GenerateMandates extends Command
{
    protected $signature = 'mandates:generate';
    protected $description = 'Génère automatiquement les mandats annuels pour tous les membres actifs le 1er juillet';

    public function handle()
    {
        $today = Carbon::now();

        // Vérifier si c'est le 1er juillet
        if ($today->month != 7 || $today->day != 1) {
            $this->info("Aujourd'hui n'est pas le 1er juillet. La commande s'arrête.");
            return 0;
        }

        DB::transaction(function() use ($today) {

            $startYear = $today->year;
            $endYear = $today->copy()->addYear()->year;

            $members = User::where('status', 'active')->get(); // membres actifs
            $mandateAmount = 42000; // montant fixe par mandat

            foreach ($members as $member) {
                // Vérifier si un mandat existe déjà pour cette année
                $existing = Mandate::where('user_id', $member->id)
                                    ->whereYear('start_date', $startYear)
                                    ->first();
                if ($existing) {
                    $this->info("Mandat déjà existant pour {$member->name} ({$startYear}-{$endYear})");
                    continue;
                }

                // Créer le mandat
                $mandate = Mandate::create([
                    'user_id'    => $member->id,
                    'start_date' => Carbon::create($startYear, 7, 1),
                    'end_date'   => Carbon::create($endYear, 6, 30),
                    'amount_due' => $mandateAmount,
                ]);

                $this->info("Mandat créé pour {$member->name} ({$startYear}-{$endYear})");

                // Créer les lignes de paiement (12 mois)
                for ($i = 0; $i < 12; $i++) {
                    $month = 7 + $i;
                    $year = $month > 12 ? $startYear + 1 : $startYear;
                    $monthNumber = $month > 12 ? $month - 12 : $month;

                    $mandate->payments()->create([
                        'amount'       => round($mandateAmount / 12), // montant mensuel
                        'payment_date' => null,
                        'status'       => 'pending',
                        'month'        => $monthNumber,
                        'year'         => $year,
                    ]);
                }

            }

        });

        $this->info('Tous les mandats pour les membres actifs ont été générés.');
        return 0;
    }
}
