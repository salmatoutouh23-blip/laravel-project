@extends('layouts.patient')

@section('title', 'Dashboard Patient')

@section('content')
<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container text-center">
        <h1 class="hero-title playfair mb-2">
            Bienvenue, {{ $patient->prenom }} {{ $patient->nom }}
        </h1>
        <p class="lead mb-4" style="font-size: 1.3rem;">
            Gérez votre santé en toute simplicité
        </p>
        <a href="{{ route('patient.medecins') }}" class="btn btn-gold mt-3">
            <i class="bi bi-search me-2"></i>Trouver un médecin
        </a>
    </div>
</section>

<!-- Statistiques -->
<section class="py-5" style="margin-top: -50px; position: relative; z-index: 100;">
    <div class="container">
        <div class="row g-4">
            @php
                $statsCards = [
                    ['icon' => 'bi-file-text', 'number' => $stats['total_documents'], 'label' => 'Documents'],
                    ['icon' => 'bi-chat-dots', 'number' => $stats['total_messages'], 'label' => 'Messages'],
                    ['icon' => 'bi-bell', 'number' => $stats['messages_non_lus'], 'label' => 'Non lus'],
                    ['icon' => 'bi-star', 'number' => $stats['total_avis'], 'label' => 'Avis donnés'],
                ];
            @endphp

            @foreach ($statsCards as $card)
                <div class="col-md-3">
                    <div class="stat-card card-custom p-4 text-center shadow-sm hover-shadow" style="transition: 0.3s;">
                        <i class="bi {{ $card['icon'] }} icon-gold mb-2" style="font-size: 2rem;"></i>
                        <div class="stat-number fs-3 fw-bold">{{ $card['number'] }}</div>
                        <p class="text-muted mb-0">{{ $card['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Actions rapides -->
<section class="section-padding py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="playfair text-blue">Vos Actions Rapides</h2>
            <div class="text-gold" style="font-size: 2rem;">━━</div>
        </div>

        <div class="row g-4">
            @php
                $actions = [
                    ['route' => 'patient.medecins', 'icon' => 'bi-search', 'title' => 'Rechercher un médecin', 'desc' => 'Trouvez un spécialiste près de chez vous parmi notre réseau de médecins qualifiés'],
                    ['route' => 'patient.messages', 'icon' => 'bi-chat-dots', 'title' => 'Messagerie', 'desc' => 'Communiquez directement avec vos médecins de manière sécurisée'],
                    ['route' => 'patient.documents', 'icon' => 'bi-folder', 'title' => 'Mes documents', 'desc' => 'Stockez et gérez tous vos documents médicaux en toute sécurité'],
                ];
            @endphp

            @foreach ($actions as $action)
                <div class="col-md-4">
                    <a href="{{ route($action['route']) }}" class="text-decoration-none">
                        <div class="card card-custom h-100 p-4 text-center shadow-sm hover-translate" style="transition: transform 0.3s;">
                            <i class="bi {{ $action['icon'] }} icon-gold mb-3" style="font-size: 2rem;"></i>
                            <h5 class="text-blue mb-2">{{ $action['title'] }}</h5>
                            <p class="text-muted">{{ $action['desc'] }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Profil Patient -->
<section class="py-5" style="background: var(--soft-white);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="d-flex align-items-center bg-white border p-4 rounded shadow-sm" style="border-color: var(--akdital-gold) !important; border-width: 3px !important;">
                    <div class="me-4 text-center">
                        <i class="bi bi-person" style="font-size: 4rem; color: var(--akdital-blue);"></i>
                    </div>
                    <div>
                        <h3 class="playfair text-blue mb-2">{{ $patient->nom_complet }}</h3>
                        <p class="text-muted mb-1">
                            <i class="bi bi-geo-alt text-gold me-2"></i>
                            {{ $patient->ville ?? 'Ville non renseignée' }}
                        </p>
                        <p class="text-muted mb-0">
                            <i class="bi bi-telephone text-gold me-2"></i>
                            {{ $patient->telephone ?? 'Non renseigné' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="search-box bg-white p-4 rounded shadow-sm">
                    <h5 class="text-blue mb-3">Informations médicales</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Groupe sanguin:</span>
                        <strong class="text-gold">{{ $patient->groupe_sanguin ?? 'Non renseigné' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Date de naissance:</span>
                        <strong class="text-gold">
                            {{ $patient->date_naissance ? $patient->date_naissance->format('d/m/Y') : 'Non renseignée' }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hover-translate:hover {
    transform: translateY(-6px);
}
.hover-shadow:hover {
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
</style>
@endsection