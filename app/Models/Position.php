<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    // Champs modifiables
    protected $fillable = ['name'];

    /**
     * Relation many-to-many avec les utilisateurs
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
