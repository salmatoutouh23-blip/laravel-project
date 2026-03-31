<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    use HasFactory;

    protected $fillable = [
        'medecin_id',
        'nom',
        'reference',
        'categorie',
        'quantite',
        'quantite_min',
        'description',
        'date_achat',
        'prix_unitaire',
        'statut',
    ];

    protected $casts = [
        'date_achat' => 'date',
        'prix_unitaire' => 'decimal:2',
    ];

    /**
     * Relation avec médecin
     */
    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }

    /**
     * Stock bas (alerte)
     */
    public function scopeStockBas($query)
    {
        return $query->whereColumn('quantite', '<=', 'quantite_min');
    }

    /**
     * Vérifier si stock bas
     */
    public function getStockBasAttribute()
    {
        return $this->quantite <= $this->quantite_min;
    }

    /**
     * Badge couleur selon statut
     */
    public function getStatutBadgeAttribute()
    {
        return match($this->statut) {
            'disponible' => 'success',
            'en_maintenance' => 'warning',
            'hors_service' => 'danger',
            default => 'secondary'
        };
    }
}