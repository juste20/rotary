<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Afficher la liste des événements
     */
    public function index()
    {
        $events = Event::orderBy('start_date', 'desc')->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    /**
     * Formulaire pour créer un nouvel événement
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Enregistrer un nouvel événement
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'location'    => 'nullable|string',
            'description' => 'nullable|string',
            'attachment'  => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $dataEvent = $request->only('title', 'start_date', 'end_date', 'location', 'description');

        // Génération du slug uniquement si title est renseigné
        if (!empty($dataEvent['title'])) {
            $dataEvent['slug'] = Str::slug($dataEvent['title']);
        }

        if ($request->hasFile('attachment')) {
            $dataEvent['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        Event::create($dataEvent);

        return redirect()->route('admin.events.index')
            ->with('success', 'Événement créé avec succès.');
    }

    /**
     * Afficher un événement avec ses présences
     */
    public function show(Event $event)
    {
        // Récupérer toutes les présences avec info utilisateur
        $attendances = $event->attendances()->with('user')->get();

        return view('admin.events.show', compact('event', 'attendances'));
    }

    /**
     * Formulaire pour éditer un événement
     */
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Mise à jour d'un événement
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title'       => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'location'    => 'nullable|string',
            'description' => 'nullable|string',
            'attachment'  => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $data = $request->only('title', 'start_date', 'end_date', 'location', 'description');

        if (!empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if ($request->hasFile('attachment')) {
            if ($event->attachment) {
                Storage::disk('public')->delete($event->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Événement mis à jour avec succès.');
    }

    /**
     * Supprimer un événement
     */
    public function destroy(Event $event)
    {
        if ($event->attachment) {
            Storage::disk('public')->delete($event->attachment);
        }

        $event->delete();

        return back()->with('success', 'Événement supprimé.');
    }
}
