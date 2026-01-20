<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'protocole_id',
        'user_id',
        'status',
    ];

    public function protocole()
    {
        return $this->belongsTo(Protocole::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
