<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Protocole;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function create(Protocole $protocole)
    {
        if ($protocole->is_closed) {
            return back()->with('error', 'Réunion clôturée.');
        }

        $users = User::all();

        return view('admin.attendances.create', compact('protocole', 'users'));
    }

    public function store(Request $request, Protocole $protocole)
    {
        if ($protocole->is_closed) {
            return back()->with('error', 'Réunion clôturée.');
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'status'  => 'required|in:present,absent,excused',
        ]);

        Attendance::create([
            'protocole_id' => $protocole->id,
            'user_id'      => $validated['user_id'],
            'status'       => $validated['status'],
        ]);

        return redirect()
            ->route('admin.protocoles.show', $protocole)
            ->with('success', 'Membre ajouté.');
    }
}
