<nav class="navbar navbar-light bg-white border-bottom py-3 sticky-top" style="z-index: 1030;">
    <div class="container">
        <a class="navbar-brand fw-bold text-theme fs-4" href="{{ url('/') }}">
            <i class="fa-solid fa-map-location-dot"></i> ntla9aw?
        </a>

        <div class="d-flex align-items-center">
            <a href="{{ route('events.create') }}" class="text-dark text-decoration-none fw-bold me-4 d-none d-md-block link-hover">
                <i class="fa-solid fa-plus text-theme me-1"></i> Créer un événement
            </a>

            @auth
                <a href="{{ route('dashboard') }}" class="text-dark text-decoration-none me-3 fw-bold link-hover">Dashboard</a>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-theme rounded-pill px-4 fw-bold shadow-sm">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-dark text-decoration-none me-3 fw-bold link-hover">Se connecter</a>
                <a href="{{ route('register') }}" class="btn btn-theme rounded-pill px-4 fw-bold shadow-sm">S'inscrire</a>
            @endauth
        </div>
    </div>
</nav>
