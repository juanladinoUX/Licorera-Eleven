<header class="dash-topbar">
    <div class="dash-topbar-inner">
        <a href="{{ route('admin.dashboard') }}" class="dash-brand" aria-label="Ir al panel administrativo de Eleven">
            <img src="{{ asset('imgs/eleven-emblema.png') }}" class="dash-brand-mark" alt="">
            <span>ELEVEN <small>Panel administrativo</small></span>
        </a>
        <div class="dash-account">
            <span class="dash-admin-name">{{ auth()->user()->Nombre }} · Admin</span>
            @unless(request()->routeIs('admin.dashboard'))
                <a class="dash-topbar-action dash-topbar-secondary" href="{{ route('admin.dashboard') }}">Panel</a>
            @endunless
            <a class="dash-topbar-action dash-topbar-primary" href="{{ route('home') }}">Ver sitio</a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="dash-topbar-action dash-topbar-secondary">Cerrar sesión</button>
            </form>
        </div>
    </div>
</header>
