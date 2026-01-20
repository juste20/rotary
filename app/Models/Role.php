<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description'
    ];

    /**
     * Utilisateurs ayant ce rôle
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Permissions associées au rôle
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
}
