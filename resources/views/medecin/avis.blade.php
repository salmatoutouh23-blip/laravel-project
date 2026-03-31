@extends('layouts.medecin')

@section('title', 'Avis Reçus')

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">Avis Reçus</h1>
        <p class="lead">Note moyenne : <strong class="text-gold">{{ number_format($stats['moyenne'], 1) }}/5</strong> ({{ $stats['total'] }} avis)</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            @forelse($avis as $item)
                <div class="col-md-6">
                    <div class="card card-custom">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="text-blue mb-1">{{ $item->patient->nom_complet }}</h5>
                                    <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="rating-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $item->note ? '-fill' : '' }} text-gold"></i>
                                    @endfor
                                </div>
                            </div>

                            @if($item->commentaire)
                                <p class="text-muted mb-0">{{ $item->commentaire }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-star" style="font-size: 4rem; color: var(--akdital-gold); opacity: 0.3;"></i>
                        <p class="text-muted mt-3">Aucun avis pour le moment</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $avis->links() }}
        </div>
    </div>
</section>

<style>
.rating-stars i {
    font-size: 1.2rem;
}
</style>
@endsection