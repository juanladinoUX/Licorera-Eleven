<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Productos | Eleven</title>
<link rel="icon" href="{{ asset('imgs/Eleven1.png') }}" type="image/png">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/estilo_producto.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-premium.css') }}">
<link rel="stylesheet" href="{{ asset('css/laravel-eleven.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/eleven-fixes.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-info.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-list.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-catalog-display.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-transition.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-promo.css') }}">
</head><body>
@include('partials.navbar')
<section class="products"><div class="container"><div class="section-header"><p class="section-subtitle">Inventario desde MySQL</p><h1 class="section-title">Nuestros productos</h1>
<p class="section-desc">Explora nuestra selección, encuentra tus favoritos y consulta la disponibilidad.</p>
<form action="{{ route('products.index') }}" method="GET" class="eleven-search"><input name="q" placeholder="Buscar producto..." value="{{ request('q') }}" maxlength="80" aria-label="Buscar producto"><button class="btn btn-primary" type="submit">Buscar</button></form>
</div>
<div class="category-pills">
@foreach(['Todos','Cerveza','Whisky','Aguardiente','Sin alcohol','Otros'] as $c)
<a class="pill {{ (($category ?: 'Todos') === $c) ? 'active' : '' }}" href="{{ route('products.index', array_filter(['categoria' => $c === 'Todos' ? null : $c,'q' => request('q')])) }}">{{ $c }}</a>
@endforeach
</div>
@if(!$databaseReady)<p class="eleven-alert">MySQL todavía no está conectado o falta importar <code>proyecto.sql</code>. Puedes revisar el diseño y configurar la BD después.</p>@endif
<div class="product-grid">
@forelse($products as $product)
<article class="product-card"><div class="product-img">@if($product->discountPercent() > 0)<span class="eleven-discount-badge">-{{ $product->discountPercent() }} % @if($product->Nombre_Promocion) · {{ $product->Nombre_Promocion }} @endif</span>@endif<img src="{{ $product->imageUrl() }}" alt="{{ $product->Nombre_Product }}">@include('partials.catalog-save-button', ['product' => $product])</div>
<div class="product-info"><span class="product-tag">{{ $product->Stock_Product }} en inventario · {{ $product->category }}</span>
<h2 class="product-title">{{ $product->Nombre_Product }}</h2>
<p class="product-desc">{{ $product->Descripcion_Product }}</p>
<div class="product-footer">@if($product->discountPercent() > 0)
<div class="eleven-discount-pricing"><s>${{ number_format((float) $product->Valor_Product,0,',','.') }}</s><span class="product-price">${{ number_format($product->effectivePriceCop(),0,',','.') }} COP</span><small>Ahorra {{ $product->discountPercent() }} % @if($product->Descuento_Fin) · hasta el {{ $product->Descuento_Fin->format('d/m/Y') }} @endif</small></div>
@else<span class="product-price">${{ number_format((float) $product->Valor_Product,0,',','.') }} COP</span>@endif</div>
</div></article>
@empty <p class="eleven-empty">No hay productos disponibles con estos filtros.</p>
@endforelse
</div>
</div></section><footer class="eleven-footer"><div class="container">© 2026 Eleven. Todos los derechos reservados. <a href="{{ route('home') }}">Volver al inicio</a></div></footer>
@include('partials.saved-list')
<script src="{{ asset('java/catalog-list.js') }}" defer></script>
<script src="{{ asset('java/script.js') }}" defer></script>@include('partials.page-transition')
</body></html>
