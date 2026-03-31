@extends('layouts.patient')

@section('title', 'Messagerie Patient')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Mes Messages</h1>
        <p class="lead" style="font-size: 1.3rem;">
            Communiquez avec vos médecins
        </p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <!-- Liste des conversations -->
            <div class="col-md-4">
                <div class="card card-custom">
                    <div class="card-body p-4">
                        <h5 class="text-blue mb-4">
                            <i class="bi bi-chat-dots me-2"></i>Conversations
                        </h5>
                        
                        @php
                            // Grouper les messages par médecin
                            $conversations = $messages->groupBy(function($msg) {
                                return $msg->expediteur_type == 'medecin' 
                                    ? $msg->expediteur_id 
                                    : $msg->destinataire_id;
                            });
                        @endphp

                        @if($conversations->count() == 0)
                            <div class="text-center py-5">
                                <i class="bi bi-chat-x" style="font-size: 3rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                                <p class="text-muted mt-3">Aucune conversation</p>
                                <a href="{{ route('patient.medecins') }}" class="btn btn-gold btn-sm mt-2">
                                    <i class="bi bi-search me-1"></i>Trouver un médecin
                                </a>
                            </div>
                        @else
                            <div class="list-group">
                                @foreach($conversations as $medecinId => $msgs)
                                    @php
                                        $lastMsg = $msgs->last();
                                        $medecin = \App\Models\Medecin::find($medecinId);
                                        $unread = $msgs->where('expediteur_type', 'medecin')
                                                       ->where('lu', false)
                                                       ->count();
                                    @endphp
                                    
                                    @if($medecin)
                                        <a href="{{ route('patient.messages.conversation', $medecin->id) }}" 
                                           class="list-group-item list-group-item-action">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1 text-blue">
                                                        <i class="bi bi-person-circle text-gold me-1"></i>
                                                        {{ $medecin->nom_complet }}
                                                    </h6>
                                                    <small class="text-muted">{{ $medecin->specialite }}</small>
                                                </div>
                                                @if($unread > 0)
                                                    <span class="badge badge-gold">{{ $unread }}</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">
                                                {{ Str::limit($lastMsg->contenu, 50) }}
                                            </small>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Zone de conversation -->
            <div class="col-md-8">
                <div class="card card-custom">
                    <div class="card-body p-4">
                        <div class="text-center py-5">
                            <i class="bi bi-chat-square-text" style="font-size: 5rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                            <h5 class="text-blue mt-4">Sélectionnez une conversation</h5>
                            <p class="text-muted">
                                Cliquez sur un médecin pour démarrer ou continuer une conversation
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection