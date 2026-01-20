<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\Event;

class GuestController extends Controller
{
    /**
     * Liste de tous les invités
     */
    public function index()
    {
        $guests = Guest::with('event')->latest()->paginate(10);
        return view('admin.guests.index', compact('guests'));
    }

    /**
     * Formulaire de création d'un invité
     */
    public function create()
    {
        $events = Event::all();
        return view('admin.guests.create', compact('events'));
    }

    /**
     * Enregistrement d'un nouvel invité
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id'  => 'required|exists:events,id',
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
        ]);

        Guest::create($validated);

        return redirect()
            ->route('guests.index')
            ->with('success', 'Invité ajouté avec succès.');
    }

    /**
     * Formulaire d'édition d'un invité
     */
    public function edit(Guest $guest)
    {
        $events = Event::all();
        return view('admin.guests.edit', compact('guest', 'events'));
    }

    /**
     * Mise à jour d'un invité
     */
    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'event_id'  => 'required|exists:events,id',
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email'     => 'nullable|email|max:255',
        ]);

        $guest->update($validated);

        return redirect()
            ->route('guests.index')
            ->with('success', 'Invité mis à jour avec succès.');
    }

    /**
     * Suppression d'un invité
     */
    public function destroy(Guest $guest)
    {
        $guest->delete();

        return redirect()
            ->route('guests.index')
            ->with('success', 'Invité supprimé avec succès.');
    }

    /**
     * Détail d'un invité
     */
    public function show(Guest $guest)
    {
        return view('admin.guests.show', compact('guest'));
    }
}
