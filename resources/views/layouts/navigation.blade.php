<nav class="site-nav">
    <div class="site-nav__inner">
        <a class="site-nav__brand" href="{{ auth()->check() ? route('dashboard') : url('/') }}">
            <x-application-logo class="site-nav__brand-logo" />
            <span>{{ config('app.name', 'Smart Event Ticket') }}</span>
        </a>

        <button aria-controls="site-mobile-menu" aria-expanded="false" class="site-nav__toggle" data-nav-toggle type="button">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="site-nav__desktop">
            <div class="site-nav__links">
                @auth
                    <a class="site-nav__link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="site-nav__link {{ request()->routeIs('events.create') ? 'is-active' : '' }}" href="{{ route('events.create') }}">Create Event</a>
                    <a class="site-nav__link {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}" href="{{ route('profile.edit') }}">Profile</a>
                @else
                    <a class="site-nav__link {{ request()->is('/') ? 'is-active' : '' }}" href="{{ url('/') }}">Home</a>
                    <a class="site-nav__link {{ request()->routeIs('login') ? 'is-active' : '' }}" href="{{ route('login') }}">Log in</a>
                    <a class="site-nav__button" href="{{ route('register') }}">Register</a>
                @endauth
            </div>

            @auth
                <div class="site-nav__account">
                    <div class="site-nav__account-text">
                        <span class="site-nav__account-name">{{ auth()->user()->name }}</span>
                        <span class="site-nav__account-email">{{ auth()->user()->email }}</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="site-nav__button site-nav__button--ghost" type="submit">Log out</button>
                    </form>
                </div>
            @endauth
        </div>
    </div>

    <div class="site-nav__mobile" data-nav-menu id="site-mobile-menu" hidden>
        @auth
            <a class="site-nav__mobile-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="site-nav__mobile-link {{ request()->routeIs('events.create') ? 'is-active' : '' }}" href="{{ route('events.create') }}">Create Event</a>
            <a class="site-nav__mobile-link {{ request()->routeIs('profile.edit') ? 'is-active' : '' }}" href="{{ route('profile.edit') }}">Profile</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="site-nav__mobile-button" type="submit">Log out</button>
            </form>
        @else
            <a class="site-nav__mobile-link {{ request()->is('/') ? 'is-active' : '' }}" href="{{ url('/') }}">Home</a>
            <a class="site-nav__mobile-link {{ request()->routeIs('login') ? 'is-active' : '' }}" href="{{ route('login') }}">Log in</a>
            <a class="site-nav__mobile-button" href="{{ route('register') }}">Register</a>
        @endauth
    </div>
</nav>
