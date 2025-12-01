<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserCreatedMail;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'roles' => 'required|array|exists:roles,id',
        ]);

        // Génération d’un mot de passe
        $password = Str::random(10);

        // Création de l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($password),
        ]);

        // Assignation des rôles
        $user->roles()->sync($request->roles);

        // Envoi de l'email de bienvenue
        Mail::to($user->email)->send(new UserCreatedMail($user, $password));

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé et email envoyé avec succès.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $assignedRoles = $user->roles->pluck('id')->toArray();
        return view('admin.users.edit', compact('user', 'roles', 'assignedRoles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'roles' => 'required|array|exists:roles,id',
        ]);

        $user->update($request->only('name', 'email'));
        $user->roles()->sync($request->roles);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour');
    }

    public function destroy(User $user)
    {
        $user->roles()->detach();
        $user->delete();

        return back()->with('success', 'Utilisateur supprimé');
    }
}
