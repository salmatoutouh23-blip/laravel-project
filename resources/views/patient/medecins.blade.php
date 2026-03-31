@extends('layouts.patient')

@section('title', 'Rechercher un Médecin')

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Trouvez Votre Médecin</h1>
        <p class="lead" style="font-size: 1.3rem;">
            Accédez à notre réseau de professionnels de santé qualifiés
        </p>
    </div>
</section>

<!-- Recherche -->
<section class="py-5" style="margin-top: -50px; position: relative; z-index: 100;">
    <div class="container">
        <div class="search-box">
            <form action="{{ route('patient.medecins') }}" method="GET">
                <div class="row g-3">
                    <!-- Recherche texte -->
                    <div class="col-md-12">
                        <label class="form-label text-blue fw-bold">Rechercher</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: var(--akdital-gold); color: white; border: none;">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Nom, spécialité, ville ou adresse..."
                                   value="{{ request('search') }}"
                                   style="border-radius: 0;">
                        </div>
                    </div>

                    <!-- Spécialité -->
                    <div class="col-md-4">
                        <label class="form-label text-blue fw-bold">Spécialité</label>
                        <select name="specialite" class="form-select" style="border-radius: 0;">
                            <option value="">Toutes les spécialités</option>
                            @foreach($specialites as $spec)
                                <option value="{{ $spec }}" {{ request('specialite') == $spec ? 'selected' : '' }}>
                                    {{ $spec }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Ville -->
                    <div class="col-md-4">
                        <label class="form-label text-blue fw-bold">Ville</label>
                        <select name="ville" class="form-select" style="border-radius: 0;">
                            <option value="">Toutes les villes</option>
                            @foreach($villes as $ville)
                                <option value="{{ $ville }}" {{ request('ville') == $ville ? 'selected' : '' }}>
                                    {{ $ville }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bouton -->
                    <div class="col-md-4">
                        <label class="form-label" style="opacity: 0;">.</label>
                        <button type="submit" class="btn btn-gold w-100">
                            <i class="bi bi-search me-2"></i>Rechercher
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Résultats -->
<section class="section-padding">
    <div class="container">
        <div class="mb-4">
            <h4 class="text-blue">
                <span class="text-gold">{{ $medecins->total() }}</span> médecin(s) trouvé(s)
            </h4>
        </div>

        @if($medecins->count() == 0)
            <div class="text-center py-5">
                <i class="bi bi-search" style="font-size: 5rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                <h4 class="text-blue mt-4">Aucun médecin trouvé</h4>
                <p class="text-muted">Essayez de modifier vos critères de recherche</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($medecins as $medecin)
                    <div class="col-md-4">
                        <div class="card card-custom h-100">
                            <div class="card-body p-4">
                                <!-- Icon -->
                                <div class="text-center mb-3">
                                    <div class="bg-white border d-inline-block p-3"
                                         style="border-color: var(--akdital-gold) !important; border-width: 2px !important;">
                                        <i class="bi bi-person" style="font-size: 3rem; color: var(--akdital-blue);"></i>
                                    </div>
                                </div>

                                <!-- Nom -->
                                <h5 class="text-center text-blue mb-2">{{ $medecin->nom_complet }}</h5>

                                <!-- Spécialité -->
                                <p class="text-center text-gold fw-bold mb-2">{{ $medecin->specialite }}</p>

                                <!-- Note moyenne -->
                                <div class="text-center mb-3">
                                    ⭐ {{ number_format($medecin->note_moyenne ?? 0, 1) }} /5
                                </div>

                                <!-- Infos -->
                                <div class="mb-3">
                                    <p class="mb-2">
                                        <i class="bi bi-geo-alt text-gold me-2"></i>{{ $medecin->ville }}
                                    </p>
                                    <p class="mb-2">
                                        <i class="bi bi-telephone text-gold me-2"></i>{{ $medecin->telephone }}
                                    </p>
                                    <p class="mb-0">
                                        <i class="bi bi-envelope text-gold me-2"></i>{{ $medecin->email }}
                                    </p>
                                </div>

                                <!-- Bouton profil -->
                                <a href="{{ route('patient.medecins.show', $medecin->id) }}" class="btn btn-blue w-100">
                                    Voir le profil
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $medecins->links() }}
            </div>
        @endif
    </div>
</section>

@endsection