@extends('layouts.medecin')

@section('title', 'Mes Patients')

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Mes Patients</h1>
        <p class="lead">Gérez vos patients</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <!-- Barre de recherche -->
        <div class="card card-custom mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('medecin.patients') }}" class="row g-3">
                    <div class="col-md-10">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Rechercher un patient (nom, prénom, téléphone)..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-gold w-100">
                            <i class="bi bi-search me-2"></i>Rechercher
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des patients -->
        <div class="row g-3">
            @forelse($patients as $patient)
                <div class="col-md-6">
                    <div class="card card-custom">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-circle me-3">
                                    {{ strtoupper(substr($patient->prenom, 0, 1)) }}{{ strtoupper(substr($patient->nom, 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="text-blue mb-1">{{ $patient->nom_complet }}</h5>
                                    @if($patient->ville)
                                        <p class="text-muted mb-0">
                                            <i class="bi bi-geo-alt text-gold me-1"></i>{{ $patient->ville }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="patient-info">
                                @if($patient->telephone)
                                    <p class="mb-2">
                                        <i class="bi bi-telephone text-gold me-2"></i>
                                        {{ $patient->telephone }}
                                    </p>
                                @endif
                                @if($patient->groupe_sanguin)
                                    <p class="mb-2">
                                        <i class="bi bi-droplet text-gold me-2"></i>
                                        Groupe sanguin : {{ $patient->groupe_sanguin }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-people" style="font-size: 4rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                        <p class="text-muted mt-3">Aucun patient trouvé</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $patients->links() }}
        </div>
    </div>
</section>

<style>
.avatar-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--akdital-blue);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.1rem;
}
</style>
@endsection