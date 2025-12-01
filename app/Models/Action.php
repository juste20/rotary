<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Media;

class Action extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'objectives',
        'location',
        'axis_id',
        'status',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // --- RELATIONS ---

    // Relation avec Axe
    public function axis()
    {
        return $this->belongsTo(Axe::class);
    }

    // Relation avec partenaires (many-to-many)
    public function partners()
    {
        return $this->belongsToMany(Partner::class, 'action_partner'); 
        // Assure-toi d'avoir la table pivot 'action_partner'
    }

    // Relation polymorphe avec Media
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable')->orderBy('id', 'DESC');
    }

    // --- AUTOMATIC SLUG ---
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($action) {
            if (empty($action->slug)) {
                $action->slug = Str::slug($action->title);
            }
        });

        static::updating(function ($action) {
            if ($action->isDirty('title')) {
                $action->slug = Str::slug($action->title);
            }
        });
    }

    // --- IMAGE MANAGEMENT ---
    public function addImages($images)
    {
        if (!$images) return;

        foreach ($images as $image) {
            if (!$image->isValid()) continue;

            $path = $image->store('actions', 'public');

            $this->media()->create([
                'path' => $path
            ]);
        }
    }

    public function deleteImages()
    {
        foreach ($this->media as $media) {
            if (Storage::disk('public')->exists($media->path)) {
                Storage::disk('public')->delete($media->path);
            }
            $media->delete();
        }
    }
}
