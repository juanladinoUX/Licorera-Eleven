@extends('orders.layout')
@section('title','Mis compras')
@section('content')
<div class="ed-pagehead"><div><span class="ed-kicker">MI CUENTA ELEVEN</span><h1>Mis compras</h1><p>Consulta tus pedidos, sus importes y el estado de pago.</p></div><a class="ed-button ed-button-gold" href="{{ route('products.index') }}">Volver al catálogo +</a></div>
<section class="ed-card ed-wide"><div class="ed-card-title"><span>▤</span><h2>Historial de la cuenta</h2></div>
@if($orders->count())
<div class="ed-tablewrap"><table class="ed-table"><thead><tr><th>N.º compra</th><th>Fecha</th><th>Estado</th><th>Líneas registradas</th><th>Total COP</th><th>Detalle</th></tr></thead><tbody>
@foreach($orders as $order)<tr><td><strong>#{{ $order->ID_Compra }}</strong></td><td>{{ $order->Fecha_Compra?->format('d/m/Y') ?? '—' }}</td><td>{{ $order->payment_status_label }}</td><td>{{ $order->items_count }}</td><td>${{ number_format((float)$order->Total_Compra,0,',','.') }}</td><td><a class="ed-pill" href="{{ route('orders.show', $order) }}">Ver detalle →</a></td></tr>@endforeach
</tbody></table></div><div class="ed-pagination">{{ $orders->links() }}</div>
@else
<div class="ed-empty"><span>◇</span><h3>No tienes registros todavía</h3><p>Selecciona artículos, ajusta las cantidades y continúa con tu pedido.</p><a class="ed-button ed-button-gold" href="{{ route('products.index') }}">Explorar catálogo</a></div>
@endif</section>
<p class="eo-disclaimer">El estado del pedido se actualiza cuando se confirma el pago. Los registros antiguos pueden no tener un estado disponible.</p>
@endsection
