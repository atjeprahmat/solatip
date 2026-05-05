<nav class="navbar navbar-expand-lg navbar-dark bg-teal sticky-top">
    <div class="container-fluid">
        @auth
            <button class="btn btn-outline-light btn-sm app-menu-toggle me-2" type="button" data-sidebar-toggle aria-label="Buka menu">
                <span class="burger-lines"></span>
            </button>
        @endauth
        <a class="navbar-brand fw-bold me-auto d-flex align-items-center gap-2" href="{{ auth()->check() ? route(auth()->user()->homeRouteName()) : route('login') }}">
            @if(\App\Support\StoreSettings::logoUrl())
                <img src="{{ \App\Support\StoreSettings::logoUrl() }}" alt="{{ \App\Support\StoreSettings::name() }}" class="store-logo-small">
            @endif
            <span>{{ \App\Support\StoreSettings::name() }}</span>
        </a>
        @auth
            <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-2 gap-md-3">
                @csrf
                <span class="text-white small user-chip">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <button class="btn btn-outline-light btn-sm" type="submit">Keluar</button>
            </form>
        @endauth
    </div>
</nav>
