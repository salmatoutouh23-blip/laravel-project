<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    use HasFactory;

    protected $table = 'medecins';

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'specialite',
        'telephone',
        'email',
        'adresse',
        'ville',
        'photo',
        'accepte_nouveaux_patients'
    ];

    protected $casts = [
        'accepte_nouveaux_patients' => 'boolean',
    ];

    // Relations
    public function tarifs()
    {
        return $this->hasMany(Tarif::class);
    }

    public function avis()
    {
        return $this->hasMany(Avis::class);
    }

    // Accesseurs
public function getNomCompletAttribute()
{
    return trim($this->prenom . ' ' . $this->nom);
}

    public function getNoteMoyenneAttribute()
    {
        return round($this->avis()->avg('note'), 1);
    }


    // Scope recherche
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('nom', 'like', "%{$search}%")
              ->orWhere('prenom', 'like', "%{$search}%")
              ->orWhere('specialite', 'like', "%{$search}%");
        });
    }
    
    public function medecin()
{
    return $this->belongsTo(Medecin::class);
}

}