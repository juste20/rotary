<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Protocole extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'date',
        'planned_time',
        'location',
        'rotary_year',
        'is_closed',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function visiteurs()
    {
        return $this->hasMany(Visiteur::class);
    }
}
