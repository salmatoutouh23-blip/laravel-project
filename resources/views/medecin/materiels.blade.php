@extends('layouts.medecin')

@section('title', 'Matériel Médical')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Gestion du Matériel</h1>
        <p class="lead" style="font-size: 1.3rem;">Équipements, consommables et médicaments</p>
    </div>
</section>

<!-- Statistiques -->
<section class="section-padding">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5" style="border-color: var(--akdital-gold) !important;">
                        <h6 class="text-muted mb-2">Total Matériel</h6>
                        <h2 class="stat-number">{{ $stats['total'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5" style="border-color: #f39c12 !important;">
                        <h6 class="text-muted mb-2">⚠️ Stock Bas</h6>
                        <h2 class="stat-number text-warning">{{ $stats['stock_bas'] }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-custom">
                    <div class="card-body p-4 border-start border-5" style="border-color: #e74c3c !important;">
                        <h6 class="text-muted mb-2">🔧 Hors Service</h6>
                        <h2 class="stat-number text-danger">{{ $stats['hors_service'] }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="card card-custom mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Catégorie</label>
                        <select name="categorie" class="form-select">
                            <option value="">Toutes</option>
                            <option value="equipement" {{ request('categorie') == 'equipement' ? 'selected' : '' }}>Équipement</option>
                            <option value="consommable" {{ request('categorie') == 'consommable' ? 'selected' : '' }}>Consommable</option>
                            <option value="medicament" {{ request('categorie') == 'medicament' ? 'selected' : '' }}>Médicament</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            <option value="">Tous</option>
                            <option value="disponible" {{ request('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="en_maintenance" {{ request('statut') == 'en_maintenance' ? 'selected' : '' }}>En maintenance</option>
                            <option value="hors_service" {{ request('statut') == 'hors_service' ? 'selected' : '' }}>Hors service</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-gold w-100">
                            <i class="bi bi-funnel me-2"></i>Filtrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tableau du matériel -->
        <div class="card card-custom">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="text-blue mb-0">Liste du Matériel</h4>
                    <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addMaterielModal">
                        <i class="bi bi-plus-circle me-2"></i>Ajouter du matériel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Référence</th>
                                <th>Catégorie</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($materiels as $materiel)
                                <tr class="{{ $materiel->stock_bas ? 'table-warning' : '' }}">
                                    <td>
                                        <strong>{{ $materiel->nom }}</strong>
                                        @if($materiel->stock_bas)
                                            <i class="bi bi-exclamation-triangle text-warning ms-2" title="Stock bas"></i>
                                        @endif
                                    </td>
                                    <td>{{ $materiel->reference ?? '-' }}</td>
                                    <td>
                                        @php
                                            $icons = [
                                                'equipement' => 'bi-wrench',
                                                'consommable' => 'bi-box',
                                                'medicament' => 'bi-capsule'
                                            ];
                                        @endphp
                                        <i class="bi {{ $icons[$materiel->categorie] ?? 'bi-circle' }} me-1"></i>
                                        {{ ucfirst($materiel->categorie) }}
                                    </td>
                                    <td>
                                        <span class="badge {{ $materiel->stock_bas ? 'bg-warning' : 'bg-success' }}">
                                            {{ $materiel->quantite }}
                                        </span>
                                        <small class="text-muted">/ min: {{ $materiel->quantite_min }}</small>
                                    </td>
                                    <td>{{ $materiel->prix_unitaire ? number_format($materiel->prix_unitaire, 2) . ' DH' : '-' }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($materiel->statut) {
                                                'disponible' => 'success',
                                                'en_maintenance' => 'warning',
                                                'hors_service' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $materiel->statut)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-box-seam" style="font-size: 3rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                                        <p class="text-muted mt-3">Aucun matériel enregistré</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $materiels->links() }}
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Ajouter Matériel -->
<div class="modal fade" id="addMaterielModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--akdital-blue); color: white;">
                <h5 class="modal-title">Ajouter du matériel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('medecin.materiels.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nom *</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Référence</label>
                        <input type="text" name="reference" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catégorie *</label>
                        <select name="categorie" class="form-select" required>
                            <option value="equipement">Équipement</option>
                            <option value="consommable">Consommable</option>
                            <option value="medicament">Médicament</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantité *</label>
                            <input type="number" name="quantite" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantité min *</label>
                            <input type="number" name="quantite_min" class="form-control" value="5" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prix unitaire (DH)</label>
                        <input type="number" name="prix_unitaire" class="form-control" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date d'achat</label>
                        <input type="date" name="date_achat" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Statut *</label>
                        <select name="statut" class="form-select" required>
                            <option value="disponible">Disponible</option>
                            <option value="en_maintenance">En maintenance</option>
                            <option value="hors_service">Hors service</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-check-circle me-2"></i>Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection