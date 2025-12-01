<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Event;
use App\Models\Action;
use App\Models\Partner;
use App\Models\Axe; // Model des 7 axes

class HomeController extends Controller
{
    public function index()
    {
        // Derniers articles
        $posts = Post::latest()->take(3)->get();

        // Prochains événements (corrigé !)
        $events = Event::whereNotNull('start_date')
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->take(3)
            ->get();

        // Dernières actions
        $actions = Action::latest()->take(3)->get();

        // Partenaires
        $partners = Partner::all();

        // Axes stratégiques
        $axes = Axe::all(); 

        return view('public.home', compact('posts', 'events', 'actions', 'partners', 'axes'));
    }
}
