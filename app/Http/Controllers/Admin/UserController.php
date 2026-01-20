<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\UserCreatedMail;

class UserController extends Controller
{
    /**
     * Affichage de la liste des utilisateurs
     */
    public function index()
    {
        $users = User::with(['roles.permissions', 'positions'])->latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Recherche d’utilisateurs
     */
    public function search(Request $request)
    {
        $query = User::with(['roles', 'positions']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Formulaire de création d’un utilisateur
     */
    public function create()
    {
        $roles = Role::all();
        $positions = Position::all();

        return view('admin.users.create', compact('roles', 'positions'));
    }

    /**
     * Enregistrement d’un nouvel utilisateur
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name'  => 'required|string',
            'email'      => 'required|email|unique:users',
            'roles'      => 'nullable|array|exists:roles,id',
            'positions'  => 'nullable|array|exists:positions,id',
            'status'     => 'required|string|in:actif,inactif',
        ]);

        // Génération automatique du mot de passe
        $password = Str::random(10);

        // Création de l'utilisateur
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'name'       => $request->last_name . ' ' . $request->first_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'status'     => $request->status,
            'password'   => Hash::make($password),
        ]);

        /**
         * Attribution des rôles
         */
        if ($request->filled('roles')) {
            $user->roles()->sync($request->roles);
        } else {
            // Assignation automatique du rôle "membre" si aucun rôle sélectionné
            $defaultRole = Role::where('slug', 'membre')->first();
            if ($defaultRole) {
                $user->roles()->attach($defaultRole->id);
            }
        }

        // 🔹 Recharge la relation roles pour que la vue voit le rôle immédiatement
        $user->load('roles');

        /**
         * Attribution des positions
         */
        if ($request->filled('positions')) {
            $user->positions()->sync($request->positions);
        }

        /**
         * Email de bienvenue
         */
        Mail::to($user->email)->send(new UserCreatedMail($user, $password));

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès');
    }

    /**
     * Formulaire d’édition d’un utilisateur
     */
    public function edit(User $user)
    {
        $user->load(['roles', 'positions']);

        $roles = Role::all();
        $positions = Position::all();
        $assignedRoles = $user->roles->pluck('id')->toArray();
        $assignedPositions = $user->positions->pluck('id')->toArray();

        return view('admin.users.edit', compact(
            'user', 'roles', 'positions', 'assignedRoles', 'assignedPositions'
        ));
    }

    /**
     * Mise à jour d’un utilisateur
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'first_name' => 'required|string',
            'last_name'  => 'required|string',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'roles'      => 'nullable|array|exists:roles,id',
            'positions'  => 'nullable|array|exists:positions,id',
            'status'     => 'required|string|in:actif,inactif',
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'name'       => $request->last_name . ' ' . $request->first_name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'status'     => $request->status,
        ]);

        // Synchronisation des rôles
        if ($request->filled('roles')) {
            $user->roles()->sync($request->roles);
        }

        // Synchronisation des positions
        $user->positions()->sync($request->positions ?? []);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour');
    }

    /**
     * Suppression d’un utilisateur
     */
    public function destroy(User $user)
    {
        $user->roles()->detach();
        $user->positions()->detach();

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé');
    }
}
