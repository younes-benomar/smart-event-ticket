@extends('layouts.app')

@section('content')
    @php
        $cities = $cities ?? collect(config('cities.morocco', []));
        $defaultCity = $defaultCity ?? ($cities->first() ?? 'Casablanca');
        $featuredCities = $featuredCities ?? collect(config('cities.featured', []));
        $eventFallbackImages = $eventFallbackImages ?? config('cities.event_fallback_images', []);
        $defaultEventImages = $eventFallbackImages['default'] ?? ['assets/images/conference.jpg'];
    @endphp

    <section class="hero-section bg-white position-relative overflow-hidden">
        <img src="{{ asset('assets/images/gauche.png') }}"
             alt="Design gauche"
             class="position-absolute top-50 start-0 translate-middle-y d-none d-lg-block"
             style="width: 300px; margin-left: 2%;">

        <img src="{{ asset('assets/images/droite.png') }}"
             alt="Design droite"
             class="position-absolute top-50 end-0 translate-middle-y d-none d-lg-block"
             style="width: 300px; margin-right: 2%;">

        <div class="container position-relative" style="z-index: 1;">
            <h1 class="hero-title">The event platform.<br>Where interests become reality.</h1>
            <p class="text-muted mt-3 mb-4 mx-auto" style="max-width: 600px;">
                Whatever your interest, from tech and networking to skill sharing, there are thousands of people who share it. Events are happening every day, sign up to join the fun.
            </p>
            <a href="{{ route('register') }}" class="btn btn-theme">Join ntla9aw?</a>
        </div>
    </section>

    <section class="container mt-5 mb-5" data-city-browser>
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
            <div class="d-flex align-items-center flex-wrap gap-3">
                <h2 class="fw-bold mb-0">Evenements a</h2>
                <select data-city-select class="form-select form-select-lg fw-bold text-theme border-0 shadow-sm" style="width: auto; background-color: #f8f9fa;">
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" @selected($city === $defaultCity)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>

            <span class="text-muted small fw-semibold">
                {{ $events->count() }} evenement{{ $events->count() > 1 ? 's' : '' }} disponible{{ $events->count() > 1 ? 's' : '' }}
            </span>
        </div>

        <div class="row g-4 mb-5">
            @foreach ($events as $event)
                @php
                    $cityKey = \Illuminate\Support\Str::slug($event->city ?: 'autre');
                    $fallbackImage = $eventFallbackImages[$cityKey] ?? $defaultEventImages[abs(crc32($cityKey)) % count($defaultEventImages)];
                    $coverImage = $event->image ? asset('storage/' . $event->image) : asset($fallbackImage);
                @endphp

                <div class="col-12 col-md-6 col-lg-3" data-city-panel="{{ $event->city }}">
                    <a href="{{ route('events.show', $event) }}" class="text-decoration-none text-reset d-block h-100">
                        <div class="card event-card border-0 shadow-sm h-100">
                            <img src="{{ $coverImage }}" class="card-img-top bg-secondary" style="aspect-ratio: 1/1; object-fit: cover; border-radius: 12px 12px 0 0;" alt="{{ $event->title }}">
                            <div class="card-body d-flex flex-column p-3">
                                <h5 class="card-title fw-bold fs-6 mb-3" style="min-height: 40px;">{{ $event->title }}</h5>
                                <p class="text-muted small mb-1"><i class="fa-solid fa-location-dot me-2 text-theme"></i>{{ $event->location ?: $event->city }}</p>
                                <p class="text-muted small mb-3"><i class="fa-regular fa-calendar me-2 text-theme"></i>{{ $event->start_time->locale('fr')->translatedFormat('d M Y') }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
                                    <span class="badge bg-dark px-3 py-2 rounded-pill fs-6">{{ $event->price == 0 ? 'Gratuit' : $event->price . ' MAD' }}</span>
                                    <span class="small fw-bold text-theme">{{ $event->city }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

            @if ($events->isEmpty())
                <div class="col-12">
                    <div class="alert alert-light rounded-4 border p-4 mb-0">
                        Aucun evenement n'a encore ete publie. Cree le premier sans changer ton design.
                    </div>
                </div>
            @else
                <div class="col-12 d-none" data-city-empty-state>
                    <div class="alert alert-light rounded-4 border p-4 mb-0">
                        Aucun evenement n'est disponible dans cette ville pour le moment.
                    </div>
                </div>
            @endif
        </div>

        <hr class="text-muted mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Evenements du jour <i class="fa-solid fa-clock text-theme fs-5"></i></h2>
            <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-theme">Voir tout</a>
        </div>

        <div class="row g-4">
            @forelse ($todayEvents as $event)
                @php
                    $cityKey = \Illuminate\Support\Str::slug($event->city ?: 'autre');
                    $fallbackImage = $eventFallbackImages[$cityKey] ?? $defaultEventImages[abs(crc32($cityKey)) % count($defaultEventImages)];
                    $coverImage = $event->image ? asset('storage/' . $event->image) : asset($fallbackImage);
                @endphp

                <div class="col-12 col-md-6 col-lg-3">
                    <a href="{{ route('events.show', $event) }}" class="text-decoration-none text-reset d-block h-100">
                        <div class="card event-card border-0 shadow-sm h-100 border-start border-4 border-theme">
                            <img src="{{ $coverImage }}" class="card-img-top bg-secondary" style="aspect-ratio: 1/1; object-fit: cover; border-radius: 12px 12px 0 0;" alt="{{ $event->title }}">
                            <div class="card-body d-flex flex-column p-3">
                                <h5 class="card-title fw-bold fs-6 mb-3" style="min-height: 40px;">{{ $event->title }}</h5>
                                <p class="text-muted small mb-1"><i class="fa-solid fa-location-dot me-2 text-theme"></i>{{ $event->city }}</p>
                                <p class="text-danger small fw-bold mb-3"><i class="fa-regular fa-calendar me-2"></i>{{ $event->start_time->locale('fr')->translatedFormat('d M Y \\a H:i') }}</p>
                                <div class="mt-auto">
                                    <span class="badge bg-dark px-3 py-2 rounded-pill fs-6">{{ $event->price == 0 ? 'Gratuit' : $event->price . ' MAD' }}</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light rounded-4 border p-4 mb-0">
                        Aucun evenement programme aujourd'hui.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <div class="container mt-5 mb-5 pb-5">
        <div class="position-relative overflow-hidden d-flex align-items-center justify-content-center bg-white"
             style="border-radius: 48px; min-height: 465px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08), 0 0 15px rgba(0, 0, 0, 0.03);">
            <img src="{{ asset('assets/images/cta.jpeg') }}"
                 alt="Rejoindre ntla9aw"
                 class="position-absolute w-100 h-100"
                 style="object-fit: cover; object-position: center; top: 0; left: 0; z-index: 0;">

            <div class="position-relative text-center mx-3 p-4" style="z-index: 1; max-width: 600px;">
                <h2 class="fw-bold mb-3 text-dark">Rejoindre <span class="text-theme">ntla9aw?</span></h2>
                <p class="text-muted mx-auto mb-4 fw-medium">
                    Les gens utilisent ntla9aw? pour rencontrer de nouvelles personnes, apprendre de nouvelles choses, trouver du soutien, sortir de leur zone de confort et poursuivre leurs passions, ensemble. L'abonnement est gratuit.
                </p>
                <a href="{{ route('register') }}" class="btn btn-dark btn-lg rounded-pill px-5 fw-bold shadow-sm">Inscrivez-vous gratuitement</a>
            </div>
        </div>
    </div>

    <section class="container mt-5 mb-5 pt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Villes populaires <i class="fa-solid fa-location-dot text-theme fs-5"></i></h2>
            <div class="d-none d-md-flex gap-2">
                <button class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px;" type="button"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="btn btn-outline-secondary rounded-circle" style="width: 40px; height: 40px;" type="button"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($featuredCities as $city)
                <div class="col-12 col-md-6 col-lg-3">
                    <button type="button"
                            class="destination-card shadow-sm w-100 border-0 p-0 bg-transparent"
                            data-city-shortcut="{{ $city['name'] }}">
                        <img src="{{ asset($city['image']) }}" class="destination-img" alt="{{ $city['name'] }}">
                        <div class="destination-overlay">
                            <h3 class="destination-title">{{ $city['name'] }}</h3>
                        </div>
                    </button>
                </div>
            @endforeach
        </div>
    </section>

    <section class="container mt-5 mb-5 pt-5 pb-5 border-top position-relative overflow-hidden">
        <div class="text-center mb-5 position-relative" style="z-index: 2;">
            <h2 class="fw-bold text-dark">Fonctionnement de <span class="text-theme">ntla9aw?</span></h2>
        </div>

        <svg class="position-absolute d-none d-lg-block"
             style="top: 25%; left: 10%; width: 80%; height: 60%; z-index: 0; opacity: 0.5;"
             viewBox="0 0 1000 400" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M 150 50 C 400 50, 300 250, 500 200 C 700 150, 800 350, 500 350"
                  stroke="#9ca3af" stroke-width="2" stroke-dasharray="6 6" fill="transparent"/>
            <polygon points="495,345 510,350 495,355" fill="#9ca3af" />
        </svg>

        <div class="row g-4 position-relative" style="z-index: 1;">
            <div class="col-12 col-md-6 col-lg-5 offset-lg-1">
                <div class="card bg-white shadow-sm rounded-4 p-4 h-100 work-card">
                    <div class="d-flex align-items-start gap-4">
                        <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="fa-solid fa-magnifying-glass fs-4 text-theme"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Decouvrir les evenements</h5>
                            <p class="text-muted small mb-2">Voyez qui organise des evenements locaux pour tout ce que vous aimez.</p>
                            <a href="{{ route('register') }}" class="text-theme fw-bold text-decoration-none small link-hover">Commencer a explorer</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-5 mt-md-5">
                <div class="card bg-white shadow-sm rounded-4 p-4 h-100 work-card">
                    <div class="d-flex align-items-start gap-4">
                        <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="fa-solid fa-user-group fs-4 text-theme"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Trouvez votre communaute</h5>
                            <p class="text-muted small mb-0">Connectez-vous autour d'interets communs et profitez d'experiences enrichissantes.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-8 col-lg-6 mx-auto mt-4 mt-md-5">
                <div class="card bg-white shadow-sm rounded-4 p-4 work-card">
                    <div class="d-flex align-items-start gap-4">
                        <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                            <i class="fa-solid fa-bullhorn fs-4 text-theme"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Creez un evenement</h5>
                            <p class="text-muted small mb-2">Creez votre propre evenement et puisez dans une communaute de milliers de personnes.</p>
                            <a href="{{ route('events.create') }}" class="text-theme fw-bold text-decoration-none small link-hover">Creer un evenement</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
