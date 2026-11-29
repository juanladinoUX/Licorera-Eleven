@extends('orders.layout')
@section('title','Compra #'.$order->ID_Compra)
@section('content')
<div class="ed-pagehead"><div><span class="ed-kicker">MI CUENTA · DETALLE DE PEDIDO</span><h1>Detalle #{{ $order->ID_Compra }}</h1><p>Fecha: {{ $order->Fecha_Compra?->format('d/m/Y') ?? 'Sin fecha' }} · Cuenta: {{ auth()->user()->Nombre }}</p></div><span class="ed-tag">{{ $order->payment_status_label }}</span></div>
@if(session('order_success'))
<div class="ed-success" role="status"><span>✓</span><div><strong>{{ session('order_success') }}</strong><p>Consulta los artículos y el estado del pago en el detalle del pedido.</p></div><button type="button" class="ed-success-close" onclick="this.parentElement.remove()" aria-label="Cerrar mensaje">×</button></div>
<script>try{localStorage.removeItem(@json('eleven-list-v6-'.auth()->id()));}catch(e){/* almacenamiento no disponible */}</script>
@endif
<div class="ed-columns ed-show-grid"><section class="ed-card"><div class="ed-card-title"><span>▤</span><h2>Artículos registrados</h2></div>
@forelse($order->items as $item)
<div class="ed-line"><img class="ed-line-photo" src="{{ $item->producto?->imageUrl() ?? asset('imgs/catalogo-placeholder.svg') }}" alt="Foto de {{ $item->producto?->Nombre_Product ?? 'producto histórico' }}" loading="lazy" width="68" height="76"><div class="ed-line-copy"><h3>{{ $item->producto?->Nombre_Product ?? 'Producto histórico #'.$item->ID_Product }}</h3><small>{{ $item->Cantidad_Por_Product }} × ${{ $item->Cantidad_Por_Product ? number_format($item->Subtotal/$item->Cantidad_Por_Product,0,',','.') : '0' }}</small></div><strong>${{ number_format($item->Subtotal,0,',','.') }}</strong></div>
@empty<p>No hay detalle asociado a este registro histórico.</p>@endforelse
<div class="ed-total"><span>Total del pedido</span><strong>${{ number_format((float)$order->Total_Compra,0,',','.') }}</strong></div></section>
<section class="ed-card"><div class="ed-card-title"><span>✓</span><h2>Información del pedido</h2></div><div class="ed-details"><div><span>Folio</span><strong>#{{ $order->ID_Compra }}</strong></div><div><span>Fecha</span><strong>{{ $order->Fecha_Compra?->format('d/m/Y') ?? '—' }}</strong></div><div><span>Estado del pago</span><strong>{{ $order->payment_status_label }}</strong></div><div><span>Método de pago</span><strong>{{ $order->payment_method_label }}</strong></div>@if($order->Referencia_Pedido)<div><span>Referencia</span><strong>{{ $order->Referencia_Pedido }}</strong></div>@endif</div><p class="ed-tip">El registro del pedido no constituye una confirmación bancaria. El comprobante no reemplaza una factura electrónica. Los pedidos históricos pueden contener detalles anteriores a esta versión.</p>
<a class="ed-button ed-button-gold" href="{{ route('orders.receipt', $order) }}" target="_blank" rel="noopener">🖨 Imprimir / Guardar PDF</a><a class="ed-back" href="{{ route('orders.index') }}">← Volver a mis compras</a></section></div>
@endsection
