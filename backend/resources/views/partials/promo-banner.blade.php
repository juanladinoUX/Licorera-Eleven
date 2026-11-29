{{-- Banner de ofertas dentro de la página. Uso: @include('partials.promo-banner') --}}
@php
    $eleven_deals = \App\Models\Product::activeDeals();
    $eleven_n = $eleven_deals->count();
@endphp
@if($eleven_n > 0 && !($onlyOffers ?? false))
    @once
        @include('partials.promo-styles')
    @endonce
    <a class="eleven-promo-banner" href="{{ route('products.index', ['oferta' => 1]) }}">
        <strong>🔥 {{ $eleven_n }} {{ $eleven_n === 1 ? 'producto en oferta' : 'productos en oferta' }}</strong>
        <span>Hasta −{{ $eleven_deals->first()->discountPercent() }}% · Ver ofertas →</span>
    </a>
@endif
