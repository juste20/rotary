<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Payment;

class Mandate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'amount_due',
        'amount_paid',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Relation vers l'utilisateur qui possède ce mandat
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Paiements liés à ce mandat
     * On relie les paiements du membre à ce mandat par user_id
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id', 'user_id');
    }
}
