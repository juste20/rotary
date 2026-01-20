<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mandate;
use App\Models\User;
use Carbon\Carbon;

class MandateController extends Controller
{
    /**
     * Liste des mandats
     */
    public function index()
    {
        $mandates = Mandate::with('user')->paginate(10);
        return view('admin.mandates.index', compact('mandates'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $users = User::all();
        return view('admin.mandates.create', compact('users'));
    }

    /**
     * Stockage
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'start_date' => 'required|date',
        ]);

        $start = Carbon::parse($request->start_date);
        $end = $start->copy()->addYear()->subDay();

        Mandate::create([
            'user_id' => $request->user_id,
            'start_date' => $start,
            'end_date' => $end,
            'amount_due' => config('rotary.annual_dues', 24000),
            'amount_paid' => 0,
        ]);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Mandat créé avec succès.');
    }

    /**
     * Affichage
     */
    public function show(Mandate $mandate)
    {
        $user = $mandate->user; // Récupère le membre associé au mandat
        return view('admin.mandates.show', compact('user', 'mandate'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit(Mandate $mandate)
    {
        $users = User::all();
        return view('admin.mandates.edit', compact('mandate', 'users'));
    }

    /**
     * Mise à jour (CORRIGÉ)
     */
    public function update(Request $request, Mandate $mandate)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $mandate->update([
            'user_id' => $request->user_id,
            // Montant annuel verrouillé
            'amount_due' => config('rotary.annual_dues', 24000),
        ]);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Mandat mis à jour avec succès.');
    }

    /**
     * Suppression
     */
    public function destroy(Mandate $mandate)
    {
        $mandate->delete();

        return back()->with('success', 'Mandat supprimé.');
    }
}
