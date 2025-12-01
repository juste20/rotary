<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Axe;

class AxeController extends Controller
{
    // Affiche tous les axes publics
    public function index()
    {
        $axes = Axe::all();
        return view('public.axes', compact('axes'));
    }

    // Optionnel : détail d’un axe
    public function show(Axe $axe)
    {
        return view('public.axes.show', compact('axe'));
    }
}
