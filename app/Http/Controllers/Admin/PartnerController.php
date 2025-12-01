<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    // Liste tous les partenaires
    public function index()
    {
        $partners = Partner::paginate(10);
        return view('admin.partners.index', compact('partners'));
    }

    // Formulaire création
    public function create()
    {
        return view('admin.partners.create');
    }

    // Stocke le nouveau partenaire
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:partners',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048', // optionnel
        ]);

        $data = $request->only('name', 'description');

        // Gestion du logo
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        Partner::create($data);

        return redirect()->route('admin.partners.index')->with('success', 'Partenaire ajouté avec succès.');
    }

    // Formulaire édition
    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    // Mise à jour du partenaire
    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'name' => 'required|string|unique:partners,name,' . $partner->id,
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'description');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')->with('success', 'Partenaire modifié avec succès.');
    }

    // Suppression du partenaire
    public function destroy(Partner $partner)
    {
        $partner->delete();
        return back()->with('success', 'Partenaire supprimé.');
    }
}
