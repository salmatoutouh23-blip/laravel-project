@extends('layouts.medecin')

@section('title', 'Dashboard Médecin')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Bienvenue, Dr. {{ $medecin->nom_complet }}</h1>
        <p class="lead" style="font-size: 1.3rem;">{{ $medecin->specialite }}</p>
    </div>
</section>

<!-- Statistiques -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5" style="border-color: var(--akdital-gold) !important;">
                        <h6 class="text-muted mb-2">RDV Aujourd'hui</h6>
                        <h2 class="stat-number">{{ $stats['rdv_aujourdhui'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5" style="border-color: #3498db !important;">
                        <h6 class="text-muted mb-2">RDV Cette Semaine</h6>
                        <h2 class="stat-number">{{ $stats['rdv_semaine'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5" style="border-color: #27ae60 !important;">
                        <h6 class="text-muted mb-2">Note Moyenne</h6>
                        <h2 class="stat-number">{{ number_format($stats['note_moyenne'], 1) }}/5</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5" style="border-color: #e74c3c !important;">
                        <h6 class="text-muted mb-2">Messages Non Lus</h6>
                        <h2 class="stat-number">{{ $stats['messages_non_lus'] }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rendez-vous du jour -->
        <div class="mb-5">
            <h2 class="playfair text-blue mb-3">Rendez-vous d'Aujourd'hui</h2>
            <div class="text-gold" style="font-size: 2rem;">━━</div>

            @if($rdvAujourdhui->count() > 0)
                <div class="row g-3 mt-3">
                    @foreach($rdvAujourdhui as $rdv)
                        <div class="col-md-6">
                            <div class="card card-custom">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="text-blue mb-1">{{ $rdv->patient->nom_complet }}</h5>
                                            <p class="text-muted mb-0">
                                                <i class="bi bi-clock text-gold me-2"></i>
                                                {{ $rdv->date_heure->format('H:i') }}
                                            </p>
                                        </div>
                                        <span class="badge badge-{{ $rdv->statut == 'confirme' ? 'success' : 'warning' }}">
                                            {{ ucfirst($rdv->statut) }}
                                        </span>
                                    </div>
                                    <p class="mb-2"><strong>Motif :</strong> {{ $rdv->motif }}</p>
                                    @if($rdv->notes)
                                        <p class="text-muted mb-0"><small>{{ $rdv->notes }}</small></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x" style="font-size: 4rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                    <p class="text-muted mt-3">Aucun rendez-vous aujourd'hui</p>
                </div>
            @endif
        </div>

        <!-- Rendez-vous à venir -->
        <div>
            <h2 class="playfair text-blue mb-3">Prochains Rendez-vous (7 jours)</h2>
            <div class="text-gold" style="font-size: 2rem;">━━</div>

            @if($rdvAVenir->count() > 0)
                <div class="table-responsive mt-3">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date & Heure</th>
                                <th>Patient</th>
                                <th>Motif</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rdvAVenir as $rdv)
                                <tr>
                                    <td>{{ $rdv->date_heure->format('d/m/Y H:i') }}</td>
                                    <td>{{ $rdv->patient->nom_complet }}</td>
                                    <td>{{ $rdv->motif }}</td>
                                    <td>
                                        <span class="badge badge-{{ $rdv->statut == 'confirme' ? 'success' : 'warning' }}">
                                            {{ ucfirst($rdv->statut) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-check" style="font-size: 4rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                    <p class="text-muted mt-3">Aucun rendez-vous à venir</p>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection