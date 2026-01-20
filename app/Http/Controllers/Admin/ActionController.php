<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Action;
use App\Models\Partner;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    // Affiche la liste des actions
    public function index()
    {
        $actions = Action::latest()->paginate(10);
        return view('admin.actions.index', compact('actions'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        $partners = Partner::all();
        return view('admin.actions.create', compact('partners'));
    }

    // Stocke une nouvelle action
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'objectives'  => 'nullable|string',
            'location'    => 'nullable|string|max:255',
            'axis'        => 'nullable|string|max:255',
            'partners'    => 'nullable|array',
            'partners.*'  => 'integer|exists:partners,id',
            'status'      => 'required|string|in:planifiée,en cours,terminée,prévue',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Stocker les partenaires dans le JSON
        $validated['partners'] = $validated['partners'] ?? [];

        $action = Action::create($validated);

        // Ajouter les images si présentes
        if ($request->hasFile('images')) {
            $action->addImages($request->file('images'));
        }

        return redirect()->route('admin.actions.index')
                         ->with('success', 'Action créée avec succès.');
    }

    // Affiche le formulaire d'édition pour une action existante
    public function edit(Action $action)
    {
        $partners = Partner::all();
        return view('admin.actions.edit', compact('action', 'partners'));
    }

    // Met à jour une action existante
    public function update(Request $request, Action $action)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'objectives'  => 'nullable|string',
            'location'    => 'nullable|string|max:255',
            'axis'        => 'nullable|string|max:255',
            'partners'    => 'nullable|array',
            'partners.*'  => 'integer|exists:partners,id',
            'status'      => 'required|string|in:planifiée,en cours,terminée,prévue',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        // Mettre à jour les partenaires dans le JSON
        $validated['partners'] = $validated['partners'] ?? [];

        // Mettre à jour les champs principaux
        $action->update($validated);

        // Ajouter les images si présentes
        if ($request->hasFile('images')) {
            $action->addImages($request->file('images'));
        }

        return redirect()->route('admin.actions.index')
                         ->with('success', 'Action mise à jour.');
    }

    // Supprime une action
    public function destroy(Action $action)
    {
        $action->deleteImages();
        $action->delete();

        return redirect()->route('admin.actions.index')
                         ->with('success', 'Action supprimée.');
    }
}
