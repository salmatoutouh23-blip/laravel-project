@extends('layouts.patient')

@section('title', 'Mes Rendez-vous')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Mes Rendez-vous</h1>
        <p class="lead" style="font-size: 1.3rem;">
            Gérez vos consultations médicales
        </p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <!-- Statistiques -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5 border-warning">
                        <h6 class="text-muted mb-2">En attente</h6>
                        <h2 class="stat-number text-warning">
                            {{ $rendezvous->where('statut', 'en_attente')->count() }}
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5 border-success">
                        <h6 class="text-muted mb-2">Confirmés</h6>
                        <h2 class="stat-number text-success">
                            {{ $rendezvous->where('statut', 'confirme')->count() }}
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5 border-primary">
                        <h6 class="text-muted mb-2">Terminés</h6>
                        <h2 class="stat-number text-primary">
                            {{ $rendezvous->where('statut', 'termine')->count() }}
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5 border-danger">
                        <h6 class="text-muted mb-2">Annulés</h6>
                        <h2 class="stat-number text-danger">
                            {{ $rendezvous->where('statut', 'annule')->count() }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des RDV -->
        <div class="card card-custom">
            <div class="card-body">
                <h4 class="text-blue mb-4">Liste de mes rendez-vous</h4>

                @if($rendezvous->count() == 0)
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x" style="font-size: 5rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                        <h5 class="text-blue mt-4">Aucun rendez-vous</h5>
                        <p class="text-muted">Prenez rendez-vous avec un médecin depuis la page "Médecins"</p>
                        <a href="{{ route('patient.medecins') }}" class="btn btn-gold mt-3">
                            <i class="bi bi-search me-2"></i>Trouver un médecin
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date et heure</th>
                                    <th>Médecin</th>
                                    <th>Spécialité</th>
                                    <th>Motif</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rendezvous as $rdv)
                                    <tr>
                                        <td>
                                            <strong>{{ $rdv->date_heure->format('d/m/Y') }}</strong><br>
                                            <small class="text-muted">{{ $rdv->date_heure->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <i class="bi bi-person-circle text-gold me-2"></i>
                                            {{ $rdv->medecin->nom_complet }}
                                        </td>
                                        <td>{{ $rdv->medecin->specialite }}</td>
                                        <td>{{ $rdv->motif }}</td>
                                        <td>
                                            @php
                                                $badgeClass = match($rdv->statut) {
                                                    'en_attente' => 'warning',
                                                    'confirme' => 'success',
                                                    'termine' => 'primary',
                                                    'annule' => 'danger',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $badgeClass }}">
                                                @switch($rdv->statut)
                                                    @case('en_attente') ⏳ En attente @break
                                                    @case('confirme') ✅ Confirmé @break
                                                    @case('termine') ✔️ Terminé @break
                                                    @case('annule') ❌ Annulé @break
                                                @endswitch
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('patient.medecins.show', $rdv->medecin->id) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="Voir le médecin">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            @if($rdv->statut != 'annule' && $rdv->statut != 'termine')
                                                <form action="{{ route('patient.rendezvous.cancel', $rdv->id) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Annuler">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $rendezvous->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection