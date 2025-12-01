<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Action;
use App\Models\Axe;
use App\Models\Partner;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    /**
     * Liste des actions
     */
    public function index()
    {
        $actions = Action::latest()->paginate(10);
        return view('admin.actions.index', compact('actions'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $axes = Axe::all();
        $partners = Partner::all();
        return view('admin.actions.create', compact('axes', 'partners'));
    }

    /**
     * Enregistrement d'une action
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'objectives'  => 'nullable|string',
            'location'    => 'nullable|string|max:255',
            'axis_id'     => 'nullable|exists:axes,id',
            'partners'    => 'nullable|array',
            'partners.*'  => 'exists:partners,id',
            'status'      => 'required|string|in:planifiée,en cours,terminée,prévue',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $action = Action::create([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'objectives'  => $validated['objectives'] ?? null,
            'location'    => $validated['location'] ?? null,
            'axis_id'     => $validated['axis_id'] ?? null,
            'status'      => $validated['status'],
            'start_date'  => $validated['start_date'] ?? null,
            'end_date'    => $validated['end_date'] ?? null,
        ]);

        // Attacher les partenaires
        if (!empty($validated['partners'])) {
            $action->partners()->sync($validated['partners']);
        }

        // Ajouter les images
        if ($request->hasFile('images')) {
            $action->addImages($request->file('images'));
        }

        return redirect()->route('admin.actions.index')
                         ->with('success', 'Action créée avec succès.');
    }

    /**
     * Formulaire édition
     */
    public function edit(Action $action)
    {
        $axes = Axe::all();
        $partners = Partner::all();

        return view('admin.actions.edit', compact('action', 'axes', 'partners'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, Action $action)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'objectives'  => 'nullable|string',
            'location'    => 'nullable|string|max:255',
            'axis_id'     => 'nullable|exists:axes,id',
            'partners'    => 'nullable|array',
            'partners.*'  => 'exists:partners,id',
            'status'      => 'required|string|in:planifiée,en cours,terminée,prévue',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $action->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'objectives'  => $validated['objectives'] ?? null,
            'location'    => $validated['location'] ?? null,
            'axis_id'     => $validated['axis_id'] ?? null,
            'status'      => $validated['status'],
            'start_date'  => $validated['start_date'] ?? null,
            'end_date'    => $validated['end_date'] ?? null,
        ]);

        // Mettre à jour les partenaires
        $action->partners()->sync($validated['partners'] ?? []);

        // Ajouter nouvelles images
        if ($request->hasFile('images')) {
            $action->addImages($request->file('images'));
        }

        return redirect()->route('admin.actions.index')
                         ->with('success', 'Action mise à jour.');
    }

    /**
     * Suppression
     */
    public function destroy(Action $action)
    {
        // Supprimer les images
        $action->deleteImages();

        // Supprimer les partenaires associés
        $action->partners()->detach();

        // Supprimer l'action
        $action->delete();

        return redirect()->route('admin.actions.index')
                         ->with('success', 'Action supprimée avec succès.');
    }
}
