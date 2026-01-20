<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Protocole;
use Illuminate\Http\Request;

class ProtocoleController extends Controller
{
    public function index()
    {
        $reunions = Protocole::latest()->get();
        return view('admin.protocoles.index', compact('reunions'));
    }

    public function create()
    {
        return view('admin.protocoles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'         => 'required|in:statutaire,assemblee',
            'date'         => 'required|date',
            'planned_time' => 'nullable|date_format:H:i',
            'location'     => 'nullable|string|max:255',
        ]);

        $year = date('Y', strtotime($request->date));
        $rotaryYear = date('n', strtotime($request->date)) >= 7
            ? "$year-" . ($year + 1)
            : ($year - 1) . "-$year";

        Protocole::create([
            'type'         => $request->type,
            'date'         => $request->date,
            'planned_time' => $request->planned_time,
            'location'     => $request->location,
            'rotary_year'  => $rotaryYear,
        ]);

        return redirect()
            ->route('admin.protocoles.index')
            ->with('success', 'Réunion créée avec succès.');
    }

    public function show(Protocole $protocole)
    {
        $protocole->load(['attendances.user', 'visiteurs']);

        return view('admin.protocoles.show', compact('protocole'));
    }

    public function update(Protocole $protocole)
    {
        if ($protocole->is_closed) {
            return back()->with('error', 'Réunion déjà clôturée.');
        }

        $protocole->update([
            'is_closed' => true,
        ]);

        return back()->with('success', 'Réunion clôturée avec succès.');
    }

    public function destroy(Protocole $protocole)
    {
        if ($protocole->is_closed) {
            return back()->with('error', 'Impossible de supprimer une réunion clôturée.');
        }

        $protocole->delete();

        return redirect()
            ->route('admin.protocoles.index')
            ->with('success', 'Réunion supprimée.');
    }
}
