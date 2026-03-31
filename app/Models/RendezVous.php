<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendez_vous';

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date_heure',
        'motif',
        'notes',
        'statut',
        'duree',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }

    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date_heure', today());
    }

    public function scopeProchains($query)
    {
        return $query->where('date_heure', '>=', now())
                     ->orderBy('date_heure');
    }
}