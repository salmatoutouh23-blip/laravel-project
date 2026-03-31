<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'prenom',
        'date_naissance',
        'adresse',
        'ville',
        'telephone',
        'photo',
        'groupe_sanguin',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation avec Documents
    public function documents()
    {
        return $this->hasMany(DocumentMedical::class);
    }

    // Relation avec Messages
    public function messages()
    {
        return $this->hasMany(Message::class, 'expediteur_id')
            ->where('expediteur_type', 'patient');
    }

    // Accesseur pour nom complet
    public function getNomCompletAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }

    // Accesseur pour photo URL
    public function getPhotoUrlAttribute()
    {
        return $this->photo 
            ? asset('storage/photos/patients/' . $this->photo)
            : asset('images/default-patient.png');
    }
    public function avis()
{
    return $this->hasMany(Avis::class);
}


public function rendezvous()
{
    return $this->hasMany(RendezVous::class);
}
}