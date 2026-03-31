<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    use HasFactory;

    protected $fillable = [
        'medecin_id',
        'acte_medical',
        'prix',
        'duree',
    ];

    protected $casts = [
        'prix' => 'decimal:2'
    ];

    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}