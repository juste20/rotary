<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'name',         // Nom complet ou champ générique
        'first_name',   // Prénom
        'last_name',    // Nom
        'email',        // Email
        'password',     // Mot de passe
        'phone',        // Téléphone
        'photo',        // Photo de profil
        'status',       // Statut : 'actif' ou 'inactif'
        'is_active',    // Booléen : utilisateur actif ou non
    ];

    /**
     * Champs masqués pour les tableaux JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversion automatique des champs en types natifs
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * ================================
     * RELATIONS
     * ================================
     */

    /**
     * Rôles de l'utilisateur (relation many-to-many)
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Permissions directes de l'utilisateur (optionnel)
     * Si vous voulez assigner des permissions directement à l'utilisateur
     */
    public function directPermissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    /**
     * Permissions cumulées de l'utilisateur via ses rôles
     * 🔹 Retourne une collection d'objets Permission
     */
    public function getPermissionsViaRoles()
    {
        return $this->roles
            ->flatMap(fn ($role) => $role->permissions)
            ->unique('id');
    }

    /**
     * Postes occupés par l'utilisateur (relation many-to-many)
     */
    public function positions()
    {
        return $this->belongsToMany(Position::class);
    }

    /**
     * Mandats de l'utilisateur (relation one-to-many)
     */
    public function mandates()
    {
        return $this->hasMany(Mandate::class);
    }

    /**
     * Paiements de l'utilisateur (relation one-to-many)
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * ================================
     * MÉTHODES MÉTIER
     * ================================
     */

    /**
     * Vérifie si l'utilisateur possède un rôle donné
     *
     * @param string $slug Slug du rôle (ex: 'president')
     * @return bool
     */
    public function hasRole(string $slug): bool
    {
        return $this->roles->contains('slug', $slug);
    }

    /**
     * Vérifie si l'utilisateur possède une permission donnée
     *
     * @param string $permission Slug de la permission (ex: 'finance.manage')
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        // Vérifie via les rôles
        return $this->roles()
            ->whereHas('permissions', function ($query) use ($permission) {
                $query->where('slug', $permission);
            })
            ->exists();
    }

    /**
     * Montant total restant à payer sur tous les mandats
     *
     * @return float|int
     */
    public function remainingAmount()
    {
        return $this->mandates->sum(
            fn ($mandate) => $mandate->remainingAmount()
        );
    }

    /**
     * Vérifie si le membre a payé un mois spécifique dans ses mandats
     *
     * @param int $month Numéro du mois (1-12)
     * @param int $year Année
     * @return bool
     */
    public function hasPaidMonth(int $month, int $year): bool
    {
        foreach ($this->mandates as $mandate) {
            if ($mandate->isMonthPaid($month, $year)) {
                return true;
            }
        }

        return false;
    }

    /**
     * ================================
     * PERMISSIONS UTILE POUR LA VUE
     * ================================
     */

    /**
     * Retourne les noms des permissions de l'utilisateur
     * 🔹 Si super-admin, renvoie toutes les permissions
     * 🔹 Sinon, récupère les permissions cumulées de tous les rôles
     *
     * @return \Illuminate\Support\Collection
     */
    public function getPermissionNames()
    {
        // Super-admin : récupère toutes les permissions
        if ($this->roles->contains(fn($role) => $role->slug === 'super-admin')) {
            return \App\Models\Permission::pluck('name')->sort()->values();
        }

        // Utilisateur normal : récupère les permissions cumulées de ses rôles
        return $this->getPermissionsViaRoles()
            ->pluck('name')
            ->unique()
            ->sort()
            ->values();
    }
}
