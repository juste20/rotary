<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class ClubController extends Controller
{
    public function rivedroite() {
        return view('club.rivedroite');
    }

    public function partners() {
        return view('club.partners');
    }

    public function members() {
        return view('club.members');
    }

    public function values() {
        return view('club.values');
    }

    public function team() {
        return view('club.team');
    }
}
