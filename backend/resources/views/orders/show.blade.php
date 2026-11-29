@extends('orders.layout')
@section('title','Compra #'.$order->ID_Compra)
@section('content')
<div class="ed-pagehead"><div><span class="ed-kicker">MI CUENTA · DETALLE DE PEDIDO</span><h1>Detalle #{{ $order->ID_Compra }}</h1><p>Fecha: {{ $order->Fecha_Compra?->format('d/m/Y') ?? 'Sin fecha' }} · Cuenta: {{ auth()->user()->Nombre }}</p></div><span class="ed-tag">{{ $order->order_status_label }}</span></div>
@if(session('order_success'))
<div class="ed-success" role="status"><span>✓</span><div><strong>{{ session('order_success') }}</strong><p>Consulta los artículos y el estado del pago en el detalle del pedido.</p></div><button type="button" class="ed-success-close" onclick="this.parentElement.remove()" aria-label="Cerrar mensaje">×</button></div>
<script>try{localStorage.removeItem(@json('eleven-list-v6-'.auth()->id()));}catch(e){/* almacenamiento no disponible */}</script>
@endif
<section class="v20-client-tracking" data-url="{{ route('orders.status',$order) }}" aria-live="polite">
<div class="v20-client-tracking-head"><div><strong>📦 Seguimiento de tu pedido</strong><p>Retiro en tienda · No se realizan domicilios por ahora.</p></div><button type="button" id="v20-refresh-status" class="v20-refresh">Actualizar estado ↻</button></div>
<p id="v20-current-state">Estado actual: <strong>{{ $order->order_status_label }}</strong></p>
<ol class="v20-steps">@foreach(['Recibido','En preparación','Listo para recoger','Retirado'] as $idx=>$step)<li data-step="{{ $idx+1 }}" class="{{ $order->order_progress >= $idx+1 ? 'done' : '' }}"><span>{{ $idx+1 }}</span><strong>{{ $step }}</strong></li>@endforeach</ol>
<p id="v20-order-note" @if(!$order->Observacion_Pedido) hidden @endif>{{ $order->Observacion_Pedido }}</p>
<small id="v20-refresh-info">{{ $order->order_status_label==='Incidencia' ? 'El equipo está revisando tu pedido.' : ($order->order_status_label==='Sin seguimiento' ? 'Este pedido todavía no cuenta con seguimiento.' : 'Actualizado: '.($order->Estado_Pedido_Actualizado_En?->format('d/m/Y H:i')??'pendiente')) }}</small>
</section>
<div class="ed-columns ed-show-grid"><section class="ed-card"><div class="ed-card-title"><span>▤</span><h2>Artículos registrados</h2></div>
@include('partials.discount-styles')
@forelse($order->items as $item)
<div class="ed-line"><img class="ed-line-photo" src="{{ $item->producto?->imageUrl() ?? asset('imgs/catalogo-placeholder.svg') }}" alt="Foto de {{ $item->producto?->Nombre_Product ?? 'producto histórico' }}" loading="lazy" width="68" height="76"><div class="ed-line-copy"><h3>{{ $item->producto?->Nombre_Product ?? 'Producto histórico #'.$item->ID_Product }}</h3>@php
  $paid = $item->Cantidad_Por_Product ? $item->Subtotal / $item->Cantidad_Por_Product : 0;
  $list = $item->producto?->effectivePriceCop() ?? 0;
  $pct = ($list > 0 && $paid > 0 && $paid < $list) ? (int) round(($list - $paid) / $list * 100) : 0;
@endphp
<small>{{ $item->Cantidad_Por_Product }} × @if($pct > 0)<s class="eleven-disc-old">${{ number_format($list,0,',','.') }}</s> <span class="eleven-disc-new">${{ number_format($paid,0,',','.') }}</span>@else ${{ number_format($paid,0,',','.') }}@endif</small>@if($pct > 0)<small class="eo-discount-note">Descuento aplicado · {{ $pct }} %</small>@endif</div><strong>${{ number_format($item->Subtotal,0,',','.') }}</strong></div>
@empty<p>No hay detalle asociado a este registro histórico.</p>@endforelse
<div class="ed-total"><span>Total del pedido</span><strong>${{ number_format((float)$order->Total_Compra,0,',','.') }}</strong></div></section>
<section class="ed-card"><div class="ed-card-title"><span>✓</span><h2>Información del pedido</h2></div><div class="ed-details"><div><span>Folio</span><strong>#{{ $order->ID_Compra }}</strong></div><div><span>Fecha</span><strong>{{ $order->Fecha_Compra?->format('d/m/Y') ?? '—' }}</strong></div><div><span>Estado del pago</span><strong>{{ $order->payment_status_label }}</strong></div><div><span>Método de pago</span><strong>{{ $order->payment_method_label }}</strong></div><div><span>Modalidad</span><strong>Retiro en tienda (sin domicilios)</strong></div><div><span>Dirección de tu cuenta</span><strong>{{ auth()->user()->Direccion ?: "Sin dirección registrada" }}</strong></div>@if($order->Referencia_Pedido)<div><span>Referencia</span><strong>{{ $order->Referencia_Pedido }}</strong></div>@endif</div><p class="ed-tip">El registro del pedido no constituye una confirmación bancaria. El comprobante no reemplaza una factura electrónica. Los pedidos históricos pueden contener detalles anteriores a esta versión.</p>
<a class="ed-button ed-button-gold" href="{{ route('orders.receipt', $order) }}" target="_blank" rel="noopener">🖨 Imprimir / Guardar PDF</a><a class="ed-back" href="{{ route('orders.index') }}">← Volver a mis compras</a></section></div>
<script src="{{ asset('java/eleven-v20-tracking.js') }}" defer></script>
@endsection
