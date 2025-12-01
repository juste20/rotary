<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Axe;
use Illuminate\Http\Request;

class AxeController extends Controller
{
    // Liste tous les axes
    public function index()
    {
        $axes = Axe::paginate(10);
        return view('admin.axes.index', compact('axes'));
    }

    // Formulaire création
    public function create()
    {
        return view('admin.axes.create');
    }

    // Stocke le nouvel axe
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|unique:axes',
            'description' => 'nullable|string',
        ]);

        Axe::create($request->only('title', 'description'));

        return redirect()->route('admin.axes.index')->with('success', 'Axe ajouté avec succès.');
    }

    // Formulaire édition
    public function edit(Axe $axe)
    {
        return view('admin.axes.edit', compact('axe'));
    }

    // Mise à jour de l’axe
    public function update(Request $request, Axe $axe)
    {
        $request->validate([
            'title' => 'required|string|unique:axes,title,' . $axe->id,
            'description' => 'nullable|string',
        ]);

        $axe->update($request->only('title', 'description'));

        return redirect()->route('admin.axes.index')->with('success', 'Axe modifié avec succès.');
    }

    // Suppression de l’axe
    public function destroy(Axe $axe)
    {
        $axe->delete();
        return back()->with('success', 'Axe supprimé.');
    }
}
