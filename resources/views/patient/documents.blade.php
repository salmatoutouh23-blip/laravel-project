@extends('layouts.patient')

@section('title', 'Mes Documents')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Mes Documents Médicaux</h1>
        <p class="lead" style="font-size: 1.3rem;">
            Gérez vos documents en toute sécurité
        </p>
    </div>
</section>

<!-- Documents -->
<section class="section-padding">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="playfair text-blue">Vos Documents</h2>
                <div class="text-gold" style="font-size: 2rem;">━━</div>
            </div>
            <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addDocumentModal">
                <i class="bi bi-plus-circle me-2"></i>
                Ajouter un document
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0" style="border-left: 5px solid var(--akdital-gold) !important;">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($documents->count() == 0)
            <div class="text-center py-5">
                <i class="bi bi-folder" style="font-size: 5rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                <h4 class="text-blue mt-4">Aucun document</h4>
                <p class="text-muted mb-4">Commencez par ajouter vos documents médicaux</p>
                <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addDocumentModal">
                    Ajouter mon premier document
                </button>
            </div>
        @else
            <div class="row g-4">
                @foreach($documents as $doc)
                    <div class="col-md-4">
                        <div class="card card-custom h-100">
                            <div class="card-body p-4">
                                <div class="text-center mb-3">
                                    <i class="bi bi-file-earmark-text icon-gold"></i>
                                </div>

                                <div class="text-center mb-3">
                                    <span class="badge badge-gold">{{ $doc->type }}</span>
                                </div>

                                <h6 class="text-center text-blue mb-3">{{ $doc->nom }}</h6>

                                @if($doc->description)
                                    <p class="text-muted small mb-3">{{ $doc->description }}</p>
                                @endif

                                <p class="text-muted small mb-3">
                                    <i class="bi bi-calendar text-gold me-2"></i>
                                    {{ $doc->created_at->format('d/m/Y') }}
                                </p>

                                <div class="d-flex gap-2">
                                    <a href="{{ asset('documents/' . $doc->fichier) }}" 
                                       target="_blank"
                                       class="btn btn-blue flex-grow-1">
                                        <i class="bi bi-eye me-1"></i> Voir
                                    </a>
                                    <form action="{{ route('patient.documents.destroy', $doc->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Supprimer ce document ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" 
                                                style="background: #dc3545; color: white;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Modal Upload -->
<div class="modal fade" id="addDocumentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 0; border-left: 5px solid var(--akdital-gold);">
            <div class="modal-header" style="border-bottom: 2px solid var(--soft-white);">
                <h5 class="modal-title playfair text-blue">Ajouter un Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('patient.documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label text-blue fw-bold">Fichier *</label>
                        <input type="file" name="fichier" class="form-control" 
                               accept=".pdf,.jpg,.jpeg,.png" required
                               style="border-radius: 0;">
                        <small class="text-muted">PDF, JPG, PNG - Max 10MB</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-blue fw-bold">Nom du document *</label>
                        <input type="text" name="nom" class="form-control" required
                               style="border-radius: 0;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-blue fw-bold">Type *</label>
                        <select name="type" class="form-select" required style="border-radius: 0;">
                            <option value="">Sélectionner un type</option>
                            <option value="Ordonnance">Ordonnance</option>
                            <option value="Analyse">Résultat d'analyse</option>
                            <option value="Radio">Radiographie</option>
                            <option value="Scanner">Scanner</option>
                            <option value="IRM">IRM</option>
                            <option value="Autre">Autre</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-blue fw-bold">Description (optionnelle)</label>
                        <textarea name="description" class="form-control" rows="3"
                                  style="border-radius: 0;"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 2px solid var(--soft-white);">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            style="border-radius: 0;">Annuler</button>
                    <button type="submit" class="btn btn-gold">
                        <i class="bi bi-upload me-2"></i>Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection