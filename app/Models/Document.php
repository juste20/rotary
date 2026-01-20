<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'file_path', 'uploaded_by', 'user_id', 'document_type'];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
