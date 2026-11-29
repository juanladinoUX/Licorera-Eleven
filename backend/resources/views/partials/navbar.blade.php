    <header>
        <div class="container header-container">
           
            <a href="{{ route('home') }}" class="logo" aria-label="Licorera Eleven - Inicio">
                <img src="{{ asset('imgs/eleven-emblema.png') }}" alt="Emblema de Licorera Eleven" class="logo-mark">
                <span class="logo-text"><span>ELEVEN</span><small>DELI &amp; DRINKS</small></span>
            </a>

            
            <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">
                <i class="fa-solid fa-bars"></i>
            </button>

            
            <div class="nav-menu" id="nav-menu">
                <nav>
                    <ul>
                        <li><a href="{{ route('home') }}">inicio</a></li>
                        @php $eleven_navDeals = \App\Models\Product::activeDeals()->count(); @endphp
                        <li><a href="{{ route('products.index') }}">productos @if($eleven_navDeals > 0)<span class="eleven-promo-dot" title="{{ $eleven_navDeals }} {{ $eleven_navDeals === 1 ? 'producto en oferta' : 'productos en oferta' }}">{{ $eleven_navDeals }}</span>@endif</a></li>
                        <li><a href="{{ route('recipes.index') }}">recetario</a></li>
                        <li><a href="{{ route('home') }}#ubicacion">ubicación</a></li><li><a href="{{ route('home') }}#domicilios">domicilios</a></li>
                        <li><a href="{{ route('home') }}#contactanos">contactanos</a></li>
                    </ul>
                </nav>

                <div class="nav-buttons">
                    @auth
                        @if(auth()->user()->Rol_User !== 'Admin')<a href="{{ route('profile') }}" class="btn btn-secondary"><i class="fa-regular fa-user"></i> Mi perfil</a>@endif
                        @if(auth()->user()->Rol_User === 'Cliente' && auth()->user()->estado)<a href="{{ route('orders.index') }}" class="btn btn-secondary"><i class="fa-solid fa-clock-rotate-left"></i> Mis compras</a>@endif
                        @can('manage-store')<a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Administración</a>@endcan
                        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button type="submit" class="btn btn-secondary">Cerrar sesión</button></form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary"><i class="fa-regular fa-user"></i> Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Crear cuenta</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

@if(\App\Models\Product::activeDeals()->isNotEmpty())@include('partials.promo-styles')@endif
@include('partials.promo-toast')

@if(session('profile_updated'))
    <div class="eleven-profile-toast" id="eleven-profile-toast" role="status" aria-live="polite">
        <span class="eleven-profile-toast-icon" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
        <div><strong>¡Cambios guardados!</strong><p>{{ session('profile_updated') }}</p></div>
        <button type="button" aria-label="Cerrar notificación" onclick="this.closest('.eleven-profile-toast').remove()"><i class="fa-solid fa-xmark"></i></button>
    </div>
@endif
