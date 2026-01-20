<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'nom',       // Nom de l'invité
        'prenom',    // Prénom de l'invité
        'telephone', // Téléphone (optionnel)
        'email',     // Email (optionnel)
        'event_id',  // L'événement auquel l'invité participe
    ];

    /**
     * Relation vers l'événement auquel l'invité participe
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
