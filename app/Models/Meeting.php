<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Meeting extends Model
{
    protected $fillable = [
        'type',
        'date',
        'planned_time',
        'location',
        'rotary_year',
        'status',
        'visual',
        'description',
        'started_at',
        'ended_at',
    ];

    /**
     * Présences des membres
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Visiteurs
     */
    public function visitors()
    {
        return $this->hasMany(Visitor::class);
    }

    /**
     * Invités
     */
    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    /**
     * Calcul automatique de l'année rotarienne
     */
    public static function computeRotaryYear($date): string
    {
        $date = Carbon::parse($date);

        return $date->month >= 7
            ? $date->year . '-' . ($date->year + 1)
            : ($date->year - 1) . '-' . $date->year;
    }
}
