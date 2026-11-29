{{-- Aviso flotante de ofertas: aparece una sola vez por sesión del navegador. Lo incluye partials/navbar. --}}
@php
    $eleven_deals = \App\Models\Product::activeDeals();
    $eleven_isAdmin = auth()->check() && auth()->user()->Rol_User === 'Admin';
@endphp
@if($eleven_deals->isNotEmpty() && !$eleven_isAdmin && !request()->routeIs('admin.*', 'orders.*'))
    @once
        @include('partials.promo-styles')
    @endonce
    <div class="eleven-promo-toast" id="eleven-promo-toast" role="status" aria-live="polite" hidden>
        <button type="button" data-promo-close aria-label="Cerrar aviso">×</button>
        <h4>🔥 ¡Hay ofertas activas!</h4>
        <ul>
            @foreach($eleven_deals->take(3) as $deal)
                <li><span>{{ \Illuminate\Support\Str::limit($deal->Nombre_Product, 32) }}</span><b>−{{ $deal->discountPercent() }}%</b></li>
            @endforeach
        </ul>
        <a class="eleven-promo-cta" href="{{ route('products.index', ['oferta' => 1]) }}">Ver {{ $eleven_deals->count() === 1 ? 'la oferta' : 'las '.$eleven_deals->count().' ofertas' }}</a>
    </div>
    <script>
    (function () {
        var toast = document.getElementById('eleven-promo-toast');
        if (!toast) return;
        try { if (sessionStorage.getItem('eleven_promo_seen') === '1') return; } catch (e) {}
        toast.hidden = false;
        function close() {
            toast.hidden = true;
            try { sessionStorage.setItem('eleven_promo_seen', '1'); } catch (e) {}
        }
        toast.querySelector('[data-promo-close]').addEventListener('click', close);
        toast.querySelector('.eleven-promo-cta').addEventListener('click', close);
        setTimeout(close, 10000);
    })();
    </script>
@endif
