@extends('layouts.medecin')

@section('title', 'Rendez-vous')

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Rendez-vous</h1>
        <p class="lead">Gérez votre planning</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <!-- Filtres -->
        <div class="card card-custom mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            <option value="">Tous</option>
                            <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                            <option value="confirme" {{ request('statut') == 'confirme' ? 'selected' : '' }}>Confirmé</option>
                            <option value="termine" {{ request('statut') == 'termine' ? 'selected' : '' }}>Terminé</option>
                            <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-gold w-100">
                            <i class="bi bi-funnel me-2"></i>Filtrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des RDV -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Date & Heure</th>
                        <th>Patient</th>
                        <th>Motif</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rendezvous as $rdv)
                        <tr>
                            <td>
                                <strong>{{ $rdv->date_heure->format('d/m/Y') }}</strong><br>
                                <small class="text-muted">{{ $rdv->date_heure->format('H:i') }}</small>
                            </td>
                            <td>{{ $rdv->patient->nom_complet }}</td>
                            <td>{{ $rdv->motif }}</td>
                            <td>
                                @php
                                    $badgeClass = match($rdv->statut) {
                                        'confirme' => 'success',
                                        'termine' => 'secondary',
                                        'annule' => 'danger',
                                        default => 'warning'
                                    };
                                @endphp
                                <span class="badge badge-{{ $badgeClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $rdv->statut)) }}
                                </span>
                            </td>
                            <td>
                                @if($rdv->statut == 'en_attente')
                                    <form method="POST" action="{{ route('medecin.rendezvous.updateStatut', $rdv->id) }}" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="statut" value="confirme">
                                        <button type="submit" class="btn btn-sm btn-success">Confirmer</button>
                                    </form>
                                    <form method="POST" action="{{ route('medecin.rendezvous.updateStatut', $rdv->id) }}" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="statut" value="annule">
                                        <button type="submit" class="btn btn-sm btn-danger">Annuler</button>
                                    </form>
                                @elseif($rdv->statut == 'confirme')
                                    <form method="POST" action="{{ route('medecin.rendezvous.updateStatut', $rdv->id) }}" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="statut" value="termine">
                                        <button type="submit" class="btn btn-sm btn-secondary">Terminer</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-calendar-x" style="font-size: 3rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                                <p class="text-muted mt-3">Aucun rendez-vous</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $rendezvous->links() }}
        </div>
    </div>
</section>
@endsection