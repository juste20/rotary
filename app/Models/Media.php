<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'mediable_id', 
        'mediable_type', 
        'path', 
        'type' // par exemple 'image', 'video', etc.
    ];

    /**
     * Relation polymorphe
     */
    public function mediable()
    {
        return $this->morphTo();
    }

    /**
     * Obtenir l'URL complète de la ressource
     */
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }

    /**
     * Vérifie si le media est une image
     */
    public function isImage()
    {
        return in_array($this->type, ['image', 'jpg', 'jpeg', 'png', 'webp']);
    }

    /**
     * Supprime le fichier du disque et l'enregistrement en base
     */
    public function deleteFile()
    {
        if (Storage::disk('public')->exists($this->path)) {
            Storage::disk('public')->delete($this->path);
        }
        $this->delete();
    }
}
