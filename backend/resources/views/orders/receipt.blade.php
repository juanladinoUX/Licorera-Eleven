<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Comprobante Eleven #{{ $order->ID_Compra }}</title><link rel="icon" href="{{ asset('imgs/eleven-emblema.png') }}"><link rel="stylesheet" href="{{ asset('css/eleven-receipt.css') }}"></head>
<body><div class="receipt-actions"><button type="button" onclick="window.print()">🖨 Imprimir o guardar PDF</button><a href="{{ route('orders.show',$order) }}">Volver</a></div>
<main class="receipt-sheet">
<div class="receipt-watermark">ELEVEN</div>
<header class="receipt-head"><div class="receipt-brand"><img src="{{ asset('imgs/eleven-emblema.png') }}" alt="Emblema corporativo Eleven"><div><strong>ELEVEN</strong><small>DELI &amp; DRINKS</small></div></div><div class="receipt-label"><strong>COMPROBANTE DE PEDIDO</strong><span>NO ES FACTURA ELECTRÓNICA</span></div></header>
<div class="receipt-rule"></div><div class="receipt-info"><div><small>NÚMERO DE PEDIDO</small><strong>#{{ $order->ID_Compra }}</strong></div><div><small>FECHA</small><strong>{{ $order->Fecha_Compra?->format('d/m/Y') ?? '—' }}</strong></div><div><small>USUARIO</small><strong>{{ $user->Nombre }} {{ $user->Apellido }}</strong><span>{{ $user->Correo }}</span></div><div><small>MEDIO DE PAGO</small><strong>{{ $order->payment_method_label }}</strong><span>{{ $order->Referencia_Pedido ?: 'Sin referencia registrada' }}</span></div></div>
<p class="receipt-payment-status"><strong>Estado del pago:</strong> {{ $order->payment_status_label }} · <strong>Seguimiento:</strong> {{ $order->order_status_label }} · <strong>Modalidad:</strong> Retiro en tienda</p>@include('partials.discount-styles')<h2>Detalle de artículos</h2><table><thead><tr><th>Descripción</th><th class="right">Cant.</th><th class="right">Precio ref.</th><th class="right">Subtotal</th></tr></thead><tbody>
@forelse($order->items as $item)
@php
  $paid = $item->Cantidad_Por_Product ? $item->Subtotal / $item->Cantidad_Por_Product : 0;
  $list = $item->producto?->effectivePriceCop() ?? 0;
  $pct = ($list > 0 && $paid > 0 && $paid < $list) ? (int) round(($list - $paid) / $list * 100) : 0;
@endphp
<tr><td>{{ $item->producto?->Nombre_Product ?? 'Producto #'.$item->ID_Product }}@if($pct > 0)<br><small>Descuento aplicado · {{ $pct }} %</small>@endif</td><td class="right">{{ $item->Cantidad_Por_Product }}</td><td class="right">@if($pct > 0)<s class="eleven-disc-old">${{ number_format($list,0,',','.') }}</s><br>@endif${{ number_format($paid,0,',','.') }}</td><td class="right">${{ number_format($item->Subtotal,0,',','.') }}</td></tr>@empty<tr><td colspan="4">No se dispone de detalles históricos.</td></tr>@endforelse
</tbody></table>
<div class="receipt-total"><div><span>Total del pedido · COP</span><strong>${{ number_format((float)$order->Total_Compra,0,',','.') }}</strong></div></div>
<div class="receipt-disclaimer"><strong>Información importante</strong><p>Este comprobante acredita el registro del pedido, no la recepción del dinero ni su aprobación por una entidad financiera. La entrega está sujeta a confirmación. No es factura electrónica ni documento equivalente.</p></div>
<footer>Eleven · Comprobante de pedido <span>Conserva tu número de pedido para futuras consultas</span></footer>
</main></body></html>
