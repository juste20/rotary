<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Liste des événements
     */
    public function index()
    {
        $events = Event::orderBy('start_date', 'desc')->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Enregistrement d'un nouvel événement
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'location'    => 'required|string',
            'description' => 'required|string',
            'status'      => 'nullable|string|in:upcoming,ongoing,completed',
        ]);

        Event::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title), 
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'location'    => $request->location,
            'description' => $request->description,
            'status'      => $request->status ?? 'upcoming',
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Événement créé avec succès.');
    }

    /**
     * Formulaire d'édition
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
            'location'    => 'required|string',
            'description' => 'required|string',
            'status'      => 'required|string|in:upcoming,ongoing,completed',
        ]);

        $event->update([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'location'    => $request->location,
            'description' => $request->description,
            'status'      => $request->status,
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'Événement mis à jour avec succès.');
    }

    /**
     * Suppression d'un événement
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return back()->with('success', 'Événement supprimé.');
    }

    /**
     * Participants / présences d’un événement
     */
    public function attendances(Event $event)
    {
        $attendances = $event->attendances()->with('user')->get();

        return view('admin.events.attendances', compact('event', 'attendances'));
    }
}
