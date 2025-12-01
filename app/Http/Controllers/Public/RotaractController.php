<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class RotaractController extends Controller
{
    // Page principale Le Rotaract
    public function index()
    {
        return view('rotaract.index');
    }

    // Page Lien avec le Rotary
    public function link()
    {
        return view('rotaract.link');
    }

    // Page Comment devenir Rotaractien
    public function join()
    {
        return view('rotaract.join');
    }
}
