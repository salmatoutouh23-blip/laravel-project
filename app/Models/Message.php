<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'expediteur_id',
        'expediteur_type',
        'destinataire_id',
        'destinataire_type',
        'contenu',
        'lu',
        'lu_at',
    ];

    protected $casts = [
        'lu' => 'boolean',
        'lu_at' => 'datetime',
    ];

    /**
     * Expéditeur (Patient ou Médecin)
     */
    public function expediteur()
    {
        return $this->morphTo();
    }

    /**
     * Destinataire (Patient ou Médecin)
     */
    public function destinataire()
    {
        return $this->morphTo();
    }

    /**
     * Marquer comme lu
     */
    public function marquerCommeLu()
    {
        if (!$this->lu) {
            $this->update([
                'lu' => true,
                'lu_at' => now(),
            ]);
        }
    }

    /**
     * Messages non lus
     */
    public function scopeNonLus($query)
    {
        return $query->where('lu', false);
    }

    /**
     * Conversation entre deux utilisateurs
     */
    public function scopeConversation($query, $user1Type, $user1Id, $user2Type, $user2Id)
    {
        return $query->where(function($q) use ($user1Type, $user1Id, $user2Type, $user2Id) {
            $q->where('expediteur_type', $user1Type)
              ->where('expediteur_id', $user1Id)
              ->where('destinataire_type', $user2Type)
              ->where('destinataire_id', $user2Id);
        })->orWhere(function($q) use ($user1Type, $user1Id, $user2Type, $user2Id) {
            $q->where('expediteur_type', $user2Type)
              ->where('expediteur_id', $user2Id)
              ->where('destinataire_type', $user1Type)
              ->where('destinataire_id', $user1Id);
        });
    }
}