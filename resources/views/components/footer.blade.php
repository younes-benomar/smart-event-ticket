<footer class="bg-white border-top pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-12 col-md-4">
                <a class="navbar-brand fw-bold text-theme fs-4 text-decoration-none" href="{{ url('/') }}">
                    <i class="fa-solid fa-map-location-dot"></i> ntla9aw?
                </a>
                <p class="text-muted mt-3 small">
                    La plateforme numéro 1 au Maroc pour découvrir des événements, partager vos passions et rencontrer de nouvelles personnes.
                </p>
            </div>

            <div class="col-6 col-md-2 offset-md-2">
                <h6 class="fw-bold mb-3 text-dark">Explorer</h6>
                <ul class="list-unstyled text-muted small">
                    <li class="mb-2"><a href="{{ url('/') }}" class="text-decoration-none text-muted link-hover">Événements</a></li>
                    <li class="mb-2"><a href="{{ route('events.create') }}" class="text-decoration-none text-muted link-hover">Créer</a></li>
                    <li class="mb-2"><a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="text-decoration-none text-muted link-hover">Tableau de bord</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-2">
                <h6 class="fw-bold mb-3 text-dark">ntla9aw?</h6>
                <ul class="list-unstyled text-muted small">
                    <li class="mb-2"><a href="{{ url('/') }}" class="text-decoration-none text-muted link-hover">À propos</a></li>
                    <li class="mb-2"><a href="{{ route('register') }}" class="text-decoration-none text-muted link-hover">Rejoindre</a></li>
                    <li class="mb-2"><a href="{{ route('login') }}" class="text-decoration-none text-muted link-hover">Aide & FAQ</a></li>
                </ul>
            </div>

            <div class="col-12 col-md-2">
                <h6 class="fw-bold mb-3 text-dark">Suivez-nous</h6>
                <div class="d-flex gap-3">
                    <a href="#" class="text-muted text-theme-hover fs-5"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-muted text-theme-hover fs-5"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="text-muted text-theme-hover fs-5"><i class="fa-brands fa-linkedin"></i></a>
                </div>
            </div>
        </div>

        <div class="row border-top mt-4 pt-3">
            <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="text-muted small mb-0">&copy; 2026 ntla9aw? - Tous droits réservés.</p>
                <div class="d-flex gap-3 mt-2 mt-md-0 small">
                    <a href="#" class="text-decoration-none text-muted link-hover">Conditions d'utilisation</a>
                    <a href="#" class="text-decoration-none text-muted link-hover">Confidentialité</a>
                </div>
            </div>
        </div>
    </div>
</footer>
