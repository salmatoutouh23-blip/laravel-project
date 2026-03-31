<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentMedical extends Model
{
    use HasFactory;

    protected $table = 'documents_medicaux';

    protected $fillable = [
        'patient_id',
        'nom',
        'type',
        'fichier',
        'taille',
        'description'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

   public function getFichierUrlAttribute()
{
    return asset('documents/' . $this->fichier);
}
}
