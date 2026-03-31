@extends('layouts.patient')

@section('title', 'Profil Médecin')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">{{ $medecin->nom_complet }}</h1>
        <p class="lead" style="font-size: 1.3rem;">{{ $medecin->specialite }}</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <!-- Informations médecin -->
            <div class="col-md-8">
                <div class="card card-custom mb-4">
                    <div class="card-body p-4">
                        <h4 class="text-blue mb-4">
                            <i class="bi bi-info-circle me-2"></i>Informations
                        </h4>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <i class="bi bi-hospital text-gold me-2"></i>
                                    <strong>Spécialité</strong><br>
                                    <span class="text-muted">{{ $medecin->specialite }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <i class="bi bi-geo-alt text-gold me-2"></i>
                                    <strong>Ville</strong><br>
                                    <span class="text-muted">{{ $medecin->ville }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <i class="bi bi-telephone text-gold me-2"></i>
                                    <strong>Téléphone</strong><br>
                                    <span class="text-muted">{{ $medecin->telephone }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <i class="bi bi-envelope text-gold me-2"></i>
                                    <strong>Email</strong><br>
                                    <span class="text-muted">{{ $medecin->email }}</span>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="p-3 bg-light rounded">
                                    <i class="bi bi-star text-gold me-2"></i>
                                    <strong>Note moyenne</strong><br>
                                    <span class="badge badge-gold">{{ number_format($medecin->note_moyenne ?? 0, 1) }}/5</span>
                                    <small class="text-muted ms-2">({{ $medecin->avis->count() }} avis)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Avis -->
                @if($medecin->avis->count() > 0)
                    <div class="card card-custom">
                        <div class="card-body p-4">
                            <h4 class="text-blue mb-4">
                                <i class="bi bi-chat-quote me-2"></i>Avis des patients
                            </h4>
                            
                            @foreach($medecin->avis->take(5) as $avis)
                                <div class="mb-3 pb-3 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong class="text-blue">{{ $avis->patient->nom_complet }}</strong>
                                            <div class="text-warning">
                                                @for($i = 0; $i < $avis->note; $i++)
                                                    ⭐
                                                @endfor
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $avis->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="text-muted mt-2 mb-0">{{ $avis->commentaire }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="col-md-4">
                <!-- Prendre RDV -->
                <div class="card card-custom mb-3">
                    <div class="card-body p-4">
                        <h5 class="text-blue mb-3">
                            <i class="bi bi-calendar-plus me-2"></i>Prendre rendez-vous
                        </h5>
                        <button class="btn btn-gold w-100" data-bs-toggle="modal" data-bs-target="#rdvModal">
                            <i class="bi bi-calendar-check me-2"></i>Demander un RDV
                        </button>
                    </div>
                </div>

                <!-- Contacter -->
                <div class="card card-custom mb-3">
                    <div class="card-body p-4">
                        <h5 class="text-blue mb-3">
                            <i class="bi bi-chat-dots me-2"></i>Contacter
                        </h5>
                        <a href="{{ route('patient.messages.conversation', $medecin->id) }}" class="btn btn-blue w-100">
                            <i class="bi bi-send me-2"></i>Envoyer un message
                        </a>
                    </div>
                </div>

                <!-- Laisser un avis -->
                <div class="card card-custom">
                    <div class="card-body p-4">
                        <h5 class="text-blue mb-3">
                            <i class="bi bi-star me-2"></i>Laisser un avis
                        </h5>
                        <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#avisModal">
                            <i class="bi bi-pencil me-2"></i>Donner mon avis
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal RDV -->
<div class="modal fade" id="rdvModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--akdital-blue); color: white;">
                <h5 class="modal-title">Demander un rendez-vous</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('patient.rendezvous.store') }}">
                @csrf
                <input type="hidden" name="medecin_id" value="{{ $medecin->id }}">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Date et heure souhaitée *</label>
                        <input type="datetime-local" name="date_heure" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Motif de consultation *</label>
                        <textarea name="motif" class="form-control" rows="3" required placeholder="Ex: Consultation de suivi, Premiers symptômes..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        Votre demande sera envoyée au médecin qui la confirmera.
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-send me-2"></i>Envoyer la demande
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Avis -->
<div class="modal fade" id="avisModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--akdital-blue); color: white;">
                <h5 class="modal-title">Donner mon avis</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('patient.avis.store') }}">
                @csrf
                <input type="hidden" name="medecin_id" value="{{ $medecin->id }}">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Note *</label>
                        <select name="note" class="form-select" required>
                            <option value="">Sélectionnez une note</option>
                            <option value="5">⭐⭐⭐⭐⭐ Excellent (5/5)</option>
                            <option value="4">⭐⭐⭐⭐ Très bien (4/5)</option>
                            <option value="3">⭐⭐⭐ Bien (3/5)</option>
                            <option value="2">⭐⭐ Moyen (2/5)</option>
                            <option value="1">⭐ Médiocre (1/5)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Commentaire *</label>
                        <textarea name="commentaire" class="form-control" rows="4" required placeholder="Partagez votre expérience..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-star me-2"></i>Publier mon avis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
