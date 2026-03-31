@extends('layouts.patient')

@section('title', 'Conversation')

@section('content')
<section class="hero-section">
    <div class="container">
        <h1 class="hero-title playfair">
            <i class="bi bi-chat-dots me-3"></i>{{ $medecin->nom_complet }}
        </h1>
        <p class="lead">{{ $medecin->specialite }}</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card card-custom">
                    <div class="card-body p-4">
                        <!-- Messages -->
                        <div class="messages-container mb-4" style="max-height: 300px; overflow-y: auto; border: 1px solid #eee; border-radius: 8px; padding: 20px;">
                            @forelse($messages as $msg)
                                <div class="mb-3 {{ $msg->expediteur_type == 'patient' ? 'text-end' : '' }}">
                                    <div class="d-inline-block p-1 rounded {{ $msg->expediteur_type == 'patient' ? 'bg-primary text-white' : 'bg-light' }}"
                                         style="max-width: 70%;">
                                        <strong class="d-block mb-1">
                                            @if($msg->expediteur_type == 'patient')
                                                <i class="bi bi-person-circle me-1"></i>Vous
                                            @else
                                                <i class="bi bi-hospital me-1"></i>Dr. {{ $medecin->nom_complet }}
                                            @endif
                                        </strong>
                                        <p class="mb-1">{{ $msg->contenu }}</p>
                                        <small style="opacity: 0.8;">{{ $msg->created_at->format('d/m/Y H:i') }}</small>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-chat" style="font-size: 3rem;"></i>
                                    <p class="mt-3">Aucun message. Commencez la conversation !</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Formulaire envoi -->
                        <form method="POST" action="{{ route('patient.messages.send') }}">
                            @csrf
                            <input type="hidden" name="medecin_id" value="{{ $medecin->id }}">
                            
                            <div class="input-group">
                                <textarea name="contenu" 
                                          class="form-control" 
                                          rows="2" 
                                          placeholder="Tapez votre message..." 
                                          required></textarea>
                                <button type="submit" class="btn btn-gold">
                                    <i class="bi bi-send"></i> Envoyer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('patient.messages') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Retour aux messages
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script>
    // Auto-scroll vers le bas
    const container = document.querySelector('.messages-container');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
</script>
@endsection
@endsection