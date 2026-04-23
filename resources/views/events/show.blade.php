@extends('layouts.app')

@section('content')
    @php
        $coverImage = $event->image
            ? asset('storage/' . $event->image)
            : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&auto=format&fit=crop&q=80';
        $categoryLabel = $event->category?->name ?? 'Événement';
    @endphp

    <div class="container mt-4">
        <div class="rounded-4 overflow-hidden position-relative shadow-sm" style="height: 450px; background-color: #f8f9fa;">
            <img src="{{ $coverImage }}" alt="{{ $event->title }}" class="w-100 h-100" style="object-fit: cover;">
        </div>
    </div>

    <div class="container mt-5 pb-5">
        @if (session('success'))
            <div class="alert alert-success rounded-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-5 position-relative">
            <div class="col-12 col-lg-8">
                <span class="badge bg-light text-theme border px-3 py-2 rounded-pill mb-3 fw-bold"><i class="fa-solid fa-code me-1"></i> {{ $categoryLabel }}</span>
                <h1 class="fw-bold mb-4 display-5 text-dark">{{ $event->title }}</h1>

                <div class="d-flex flex-column gap-4 mb-5 mt-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="border rounded-3 d-flex align-items-center justify-content-center text-theme shadow-sm" style="width: 60px; height: 60px; background-color: rgba(107, 123, 86, 0.05);">
                            <i class="fa-regular fa-calendar fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $event->start_time->locale('fr')->translatedFormat('l, d F Y') }}</h5>
                            <span class="text-muted">{{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }} (Heure du Maroc)</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <div class="border rounded-3 d-flex align-items-center justify-content-center text-theme shadow-sm" style="width: 60px; height: 60px; background-color: rgba(107, 123, 86, 0.05);">
                            <i class="fa-solid fa-location-dot fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $event->city }}</h5>
                            <span class="text-muted">{{ $event->location ?? 'Lieu à confirmer' }}</span>
                        </div>
                    </div>
                </div>

                <hr class="mb-4 text-muted">
                <h4 class="fw-bold mb-3 text-dark">À propos de cet événement</h4>
                <div class="text-muted fs-5" style="line-height: 1.8;">
                    <p>{{ $event->description ?: 'Aucune description n’a encore été ajoutée pour cet événement.' }}</p>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 p-4 sticky-top" style="top: 100px; z-index: 10;">
                    <h4 class="fw-bold mb-4 text-center">Réservation</h4>

                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                        <span class="text-muted fs-5">Prix unitaire</span>
                        <span class="fw-bold display-6 text-theme">{{ $event->price == 0 ? 'Gratuit' : $event->price . ' MAD' }}</span>
                    </div>

                    <button class="btn btn-theme w-100 py-3 fw-bold fs-5 rounded-pill shadow-sm mb-3" type="button">Réserver ma place</button>

                    <p class="text-center text-muted small mb-0">
                        <i class="fa-solid fa-shield-halved me-1 text-theme"></i>
                        Billetterie sécurisée et QR code généré par <span class="fw-bold text-dark">ntla9aw?</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
