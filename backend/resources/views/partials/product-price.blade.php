{{-- Precio de un producto para el cliente: muestra el descuento si está vigente hoy. Uso: @include('partials.product-price', ['product' => $product]) --}}
@php
    $eleven_pct = $product->discountPercent();
    $eleven_list = $product->effectivePriceCop();
    $eleven_final = $product->finalPriceCop();
@endphp
@if($eleven_pct > 0)
    @once
        @include('partials.discount-styles')
    @endonce
    <div class="eleven-disc-price">
        <span class="eleven-disc-meta"><span class="eleven-disc-badge">−{{ $eleven_pct }}%</span><s class="eleven-disc-old">${{ number_format($eleven_list, 0, ',', '.') }}</s></span>
        <span class="product-price">${{ number_format($eleven_final, 0, ',', '.') }} COP</span>
        <small class="eleven-disc-promo">{{ $product->Nombre_Promocion ?: 'Precio especial' }}@if($product->Descuento_Fin) · válido hasta el {{ $product->Descuento_Fin->format('d/m/Y') }}@endif</small>
    </div>
@else
    <span class="product-price">${{ number_format($eleven_list, 0, ',', '.') }} COP</span>
@endif
