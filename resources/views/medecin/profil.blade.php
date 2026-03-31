@extends('layouts.medecin')

@section('title', 'Mon Profil')

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Mon Profil</h1>
        <p class="lead">Dr. {{ $medecin->nom_complet }}</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <!-- Informations personnelles -->
            <div class="col-md-6">
                <div class="card card-custom h-100">
                    <div class="card-body p-4">
                        <h4 class="text-blue mb-4">Informations Personnelles</h4>
                        <div class="info-row">
                            <i class="bi bi-person-badge text-gold me-3"></i>
                            <div>
                                <small class="text-muted">Nom complet</small>
                                <p class="mb-0"><strong>Dr. {{ $medecin->nom_complet }}</strong></p>
                            </div>
                        </div>
                        <div class="info-row">
                            <i class="bi bi-hospital text-gold me-3"></i>
                            <div>
                                <small class="text-muted">Spécialité</small>
                                <p class="mb-0"><strong>{{ $medecin->specialite }}</strong></p>
                            </div>
                        </div>
                        @if($medecin->ville)
                            <div class="info-row">
                                <i class="bi bi-geo-alt text-gold me-3"></i>
                                <div>
                                    <small class="text-muted">Ville</small>
                                    <p class="mb-0"><strong>{{ $medecin->ville }}</strong></p>
                                </div>
                            </div>
                        @endif
                        @if($medecin->telephone)
                            <div class="info-row">
                                <i class="bi bi-telephone text-gold me-3"></i>
                                <div>
                                    <small class="text-muted">Téléphone</small>
                                    <p class="mb-0"><strong>{{ $medecin->telephone }}</strong></p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tarifs -->
            <div class="col-md-6">
                <div class="card card-custom h-100">
                    <div class="card-body p-4">
                        <h4 class="text-blue mb-4">Mes Tarifs</h4>
                        @if($medecin->tarifs && $medecin->tarifs->count() > 0)
                            @foreach($medecin->tarifs as $tarif)
                                <div class="tarif-row">
                                    <div>
                                        <strong>{{ $tarif->type_consultation }}</strong>
                                    </div>
                                    <div class="text-gold">
                                        <strong>{{ $tarif->montant }} DH</strong>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">Aucun tarif configuré</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.info-row {
    display: flex;
    align-items: start;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}
.info-row:last-child {
    border-bottom: none;
}
.info-row i {
    font-size: 1.5rem;
}
.tarif-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}
.tarif-row:last-child {
    border-bottom: none;
}
</style>
@endsection