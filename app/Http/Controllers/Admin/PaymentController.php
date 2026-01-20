<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Trésorerie globale (par membre)
     */
    public function index()
    {
        $users = User::with(['mandates.payments'])->get();

        return view('admin.payments.index', compact('users'));
    }

    /**
     * Page DÉTAILS d’un membre (liste de ses mandats)
     */
    public function show(User $user)
    {
        // Récupère les mandats avec leurs paiements
        $mandates = $user->mandates()
            ->with('payments')
            ->orderBy('start_date', 'desc')
            ->get();

        // Préparer un tableau pour chaque mandat avec l'historique mensuel
        $monthsNames = [
            'mars', 'avril', 'mai', 'juin', 'juillet', 'août',
            'septembre', 'octobre', 'novembre', 'décembre', 'janvier', 'février'
        ];

        $mandatesWithMonths = $mandates->map(function($mandate) use ($monthsNames) {
            $months = [];

            foreach ($monthsNames as $index => $monthName) {
                $monthNumber = ($index + 3) % 12 + 1; // mars = 3
                $year = $monthNumber >= 3 ? $mandate->start_date->year : $mandate->end_date->year;

                // Filtrer les paiements pour ce mois et cette année
                $payment = $mandate->payments->first(function($p) use ($year, $monthNumber) {
                    return $p->payment_date->year == $year && $p->payment_date->month == $monthNumber;
                });

                $months[] = [
                    'name' => ucfirst($monthName),
                    'payment' => $payment,
                ];
            }

            return [
                'mandate' => $mandate,
                'months' => $months,
                'total' => $mandate->amount_due,
                'paid' => $mandate->payments->where('status','completed')->sum('amount'),
                'remaining' => $mandate->amount_due - $mandate->payments->where('status','completed')->sum('amount'),
                'status' => ($mandate->amount_due - $mandate->payments->where('status','completed')->sum('amount')) <= 0 ? 'Terminé' : 'En cours',
            ];
        });

        return view('admin.payments.show', compact('user', 'mandatesWithMonths'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $users = User::all();
        return view('admin.payments.create', compact('users'));
    }

    /**
     * Enregistrement d’un paiement
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'amount'          => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,card,mobile',
            'status'          => 'required|in:pending,completed,failed',
            'payment_date'   => 'required|date',
        ]);

        $user = User::findOrFail($request->user_id);
        $paymentDate = Carbon::parse($request->payment_date);

        /**
         * 🔹 Détermination de l’année du mandat (année rotarienne)
         */
        $mandateYear = $paymentDate->month >= 7
            ? $paymentDate->year
            : $paymentDate->year - 1;

        /**
         * 🔹 Récupération ou création automatique du mandat
         */
        $mandate = $user->mandates()
            ->whereYear('start_date', $mandateYear)
            ->first();

        if (!$mandate) {
            $mandate = $user->mandates()->create([
                'start_date' => Carbon::create($mandateYear, 7, 1),
                'end_date'   => Carbon::create($mandateYear + 1, 6, 30),
                'amount_due' => 42000,
            ]);
        }

        /**
         * 🔹 Vérification : paiement déjà effectué pour ce mois
         */
        $existingPayment = Payment::where('mandate_id', $mandate->id)
            ->where('month', $paymentDate->month)
            ->where('year', $paymentDate->year)
            ->first();

        if ($existingPayment) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment_date' =>
                        'Vous avez déjà payé pour ce mois, veuillez choisir un autre mois.',
                ]);
        }

        /**
         * 🔹 Création du paiement
         */
        Payment::create([
            'user_id'         => $user->id,
            'mandate_id'      => $mandate->id,
            'amount'          => $request->amount,
            'status'          => $request->status,
            'payment_method' => $request->payment_method,
            'payment_date'   => $paymentDate,
            'month'           => $paymentDate->month,
            'year'            => $paymentDate->year,
            'description'     => 'Cotisation Rotary',
        ]);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Paiement ajouté avec succès.');
    }

    /**
     * Formulaire d’édition
     */
    public function edit(Payment $payment)
    {
        $users = User::all();
        return view('admin.payments.edit', compact('payment', 'users'));
    }

    /**
     * Mise à jour du paiement
     */
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'amount'          => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,card,mobile',
            'status'          => 'required|in:pending,completed,failed',
            'payment_date'   => 'required|date',
        ]);

        $paymentDate = Carbon::parse($request->payment_date);

        /**
         * 🔹 Vérification doublon (hors paiement en cours)
         */
        $duplicate = Payment::where('mandate_id', $payment->mandate_id)
            ->where('month', $paymentDate->month)
            ->where('year', $paymentDate->year)
            ->where('id', '!=', $payment->id)
            ->first();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'payment_date' =>
                        'Vous avez déjà payé pour ce mois, veuillez choisir un autre mois.',
                ]);
        }

        $payment->update([
            'user_id'         => $request->user_id,
            'amount'          => $request->amount,
            'status'          => $request->status,
            'payment_method' => $request->payment_method,
            'payment_date'   => $paymentDate,
            'month'           => $paymentDate->month,
            'year'            => $paymentDate->year,
        ]);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Paiement mis à jour avec succès.');
    }

    /**
     * Suppression
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return back()->with('success', 'Paiement supprimé.');
    }
}
