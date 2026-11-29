{{-- Transición discreta solo para las rutas Inicio, Productos y Recetario. --}}
<div id="eleven-page-transition" class="eleven-page-transition" aria-hidden="true"
     data-home="{{ route('home') }}" data-products="{{ route('products.index') }}" data-recipes="{{ route('recipes.index') }}">
    <div class="eleven-transition-center" role="presentation">
        <span class="eleven-transition-emblem"><img src="{{ asset('imgs/eleven-emblema.png') }}" alt=""></span>
        <strong>ELEVEN</strong><span class="eleven-transition-tagline">DELI &amp; DRINKS</span>
        <span class="eleven-transition-progress"></span>
    </div>
</div>
<script src="{{ asset('java/eleven-transition.js') }}" defer></script>
