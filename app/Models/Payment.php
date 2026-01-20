<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    /**
     * Colonnes autorisées en mass assignment
     */
    protected $fillable = [
        'user_id',
        'mandate_id',
        'amount',
        'status',
        'payment_method',
        'payment_date',
        'month',
        'year',
        'transaction_id',
        'description',
    ];

    /**
     * Casts automatiques
     */
    protected $casts = [
        'payment_date' => 'date',
        'amount'       => 'decimal:2',
    ];

    /* ===========================
     |  Relations
     |===========================*/

    /**
     * Un paiement appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Un paiement appartient à un mandat
     */
    public function mandate()
    {
        return $this->belongsTo(Mandate::class);
    }

    /* ===========================
     |  Scopes utiles
     |===========================*/

    /**
     * Paiements validés
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Paiements en attente
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Paiements échoués
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /* ===========================
     |  Helpers
     |===========================*/

    /**
     * Vérifie si le paiement est payé
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Libellé lisible du moyen de paiement
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cash'   => 'Espèces',
            'card'   => 'Carte bancaire',
            'mobile' => 'Mobile money',
            default  => '—',
        };
    }

    /**
     * Libellé lisible du statut
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'En attente',
            'completed' => 'Terminé',
            'failed'    => 'Échoué',
            default     => ucfirst($this->status),
        };
    }
}
