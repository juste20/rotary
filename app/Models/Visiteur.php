<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visiteur extends Model
{
    use HasFactory;

    protected $fillable = [
        'protocole_id',
        'nom',
        'prenom',
        'type_club',
        'club',
        'poste',
        'telephone',
        'email',
    ];

    public function protocole()
    {
        return $this->belongsTo(Protocole::class);
    }
}
