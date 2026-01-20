<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visiteur;
use App\Models\Protocole;
use Illuminate\Http\Request;

class VisiteurController extends Controller
{
    public function create(Protocole $protocole)
    {
        if ($protocole->is_closed) {
            return back()->with('error', 'Réunion clôturée.');
        }

        return view('admin.visiteurs.create', compact('protocole'));
    }

    public function store(Request $request, Protocole $protocole)
    {
        if ($protocole->is_closed) {
            return back()->with('error', 'Réunion clôturée.');
        }

        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'type_club' => 'nullable|string|max:255',
            'club'      => 'nullable|string|max:255',
            'poste'     => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:255',
        ]);

        Visiteur::create([
            'protocole_id' => $protocole->id,
            'nom'          => $request->nom,
            'prenom'       => $request->prenom,
            'type_club'    => $request->type_club,
            'club'         => $request->club,
            'poste'        => $request->poste,
            'telephone'    => $request->telephone,
            'email'        => $request->email,
        ]);

        return redirect()
            ->route('admin.protocoles.show', $protocole)
            ->with('success', 'Visiteur ajouté.');
    }
}
