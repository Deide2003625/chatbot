<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'credits',
        'price',
        'package_name',
        'status',
        'transaction_id',
        'payment_url',
        'fedapay_transaction_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'credits' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Statuts possibles
     */
    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Vérifier si la transaction est complétée
     */
    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Vérifier si la transaction est en attente
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Vérifier si la transaction a échoué
     */
    public function isFailed()
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Obtenir le libellé du statut
     */
    public function getStatusLabel()
    {
        $labels = [
            self::STATUS_PENDING => 'En attente',
            self::STATUS_COMPLETED => 'Complétée',
            self::STATUS_FAILED => 'Échouée',
            self::STATUS_CANCELLED => 'Annulée'
        ];

        return $labels[$this->status] ?? 'Inconnu';
    }

    /**
     * Obtenir la couleur du statut pour l'affichage
     */
    public function getStatusColor()
    {
        $colors = [
            self::STATUS_PENDING => 'yellow',
            self::STATUS_COMPLETED => 'green',
            self::STATUS_FAILED => 'red',
            self::STATUS_CANCELLED => 'gray'
        ];

        return $colors[$this->status] ?? 'gray';
    }
}
