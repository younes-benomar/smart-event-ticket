@extends('layouts.app')

@section('content')
    <div class="container my-5 pb-5" style="min-height: 70vh;">
        @if (session('success'))
            <div class="alert alert-success rounded-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px;">
                    <div class="text-center mb-4 pb-3 border-bottom">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="fa-solid fa-user fs-1 text-theme"></i>
                        </div>
                        <h5 class="fw-bold mb-0">{{ auth()->user()->name }}</h5>
                        <span class="text-muted small">{{ auth()->user()->email }}</span>
                    </div>

                    <nav class="nav flex-column dashboard-sidebar">
                        <a class="nav-link active" href="{{ route('dashboard') }}"><i class="fa-solid fa-ticket w-20px me-2"></i> Mes billets</a>
                        <a class="nav-link" href="{{ route('dashboard') }}"><i class="fa-solid fa-calendar-check w-20px me-2"></i> Mes evenements crees</a>
                        <a class="nav-link" href="{{ route('profile.edit') }}"><i class="fa-solid fa-gear w-20px me-2"></i> Parametres</a>
                        <hr>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link text-danger border-0 bg-transparent text-start w-100">
                                <i class="fa-solid fa-right-from-bracket w-20px me-2"></i> Deconnexion
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <div class="col-12 col-lg-9">
                <h3 class="fw-bold mb-4 text-dark">Mes evenements crees ({{ $events->count() }})</h3>

                @if ($events->isEmpty())
                    <div class="alert alert-light text-center rounded-4 border p-5">
                        <i class="fa-solid fa-calendar-xmark fs-1 text-muted mb-3"></i>
                        <h5 class="fw-bold">Vous n'avez pas encore cree d'evenements.</h5>
                        <a href="{{ route('events.create') }}" class="btn btn-theme mt-2 rounded-pill px-4">Creer mon premier evenement</a>
                    </div>
                @else
                    @foreach ($events as $event)
                        @php($shareUrl = route('events.show', $event))

                        <div class="ticket-card shadow-sm mb-4">
                            <div class="row g-0">
                                <div class="col-12 col-md-8 p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold">
                                            {{ $event->requires_approval ? 'Validation requise' : 'Actif' }}
                                        </span>
                                        <span class="text-muted small fw-bold">ID: #{{ $event->share_code }}</span>
                                    </div>

                                    <h4 class="fw-bold mb-3">{{ $event->title }}</h4>

                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="fa-regular fa-calendar me-2 text-theme"></i>
                                        <span>{{ $event->start_time->locale('fr')->translatedFormat('d/m/Y \\a H:i') }}</span>
                                    </div>
                                    <div class="d-flex align-items-center text-muted">
                                        <i class="fa-solid fa-location-dot me-2 text-theme"></i>
                                        <span>{{ $event->location ?? $event->city }}</span>
                                    </div>
                                </div>

                                <div class="col-12 col-md-4 ticket-qr-section gap-2">
                                    <div class="ticket-qr-box w-100">
                                        <div class="ticket-qr-canvas"
                                             data-qr-code
                                             data-qr-text="{{ $shareUrl }}"
                                             data-qr-label="{{ $event->share_code }}">
                                        </div>
                                    </div>

                                    <div class="text-center w-100 mb-1">
                                        <div class="small text-uppercase text-muted fw-bold">Code de partage</div>
                                        <div class="fw-bold">{{ $event->share_code }}</div>
                                    </div>

                                    <span class="badge bg-dark text-white w-100 py-2 fs-6 mb-2">
                                        {{ $event->price == 0 ? 'Gratuit' : $event->price . ' MAD' }}
                                    </span>

                                    <a href="{{ $shareUrl }}" class="btn btn-outline-dark btn-sm rounded-pill fw-bold w-100">
                                        <i class="fa-solid fa-eye me-1"></i> Voir la page
                                    </a>

                                    <a href="{{ route('events.create') }}" class="btn btn-light border btn-sm rounded-pill fw-bold w-100 text-muted">
                                        <i class="fa-solid fa-plus me-1"></i> Creer un autre
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
@endsection
