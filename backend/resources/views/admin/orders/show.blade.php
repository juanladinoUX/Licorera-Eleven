<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pedido #{{ $order->ID_Compra }} | Eleven</title><link rel="stylesheet" href="{{ asset('css/eleven-dashboard.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-v20.css') }}"></head><body class="eleven-panel">
@include('admin.partials.topbar')
<main class="v20-shell">
<div class="v20-head"><div><span class="dash-eyebrow">SEGUIMIENTO INTERNO</span><h1>Pedido #{{ $order->ID_Compra }}</h1><p>{{ $order->Fecha_Compra?->format('d/m/Y') ?? 'Sin fecha' }} · Retiro en tienda</p></div><a href="{{ route('admin.orders.index') }}" class="dash-btn ghost">← Todos los pedidos</a></div>
@if(session('success'))<div class="v20-success" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="v20-alert" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="v20-columns"><section class="v20-card"><h2>Datos del cliente</h2>
<dl class="v20-details"><dt>Nombre</dt><dd>{{ $order->usuario ? trim($order->usuario->Nombre.' '.$order->usuario->Apellido) : 'Cuenta no disponible' }}</dd><dt>Correo</dt><dd>{{ $order->usuario?->Correo ?: 'No registrado' }}</dd><dt>Teléfono</dt><dd>{{ $order->usuario?->Telefono ?: 'No registrado' }}</dd><dt>Dirección registrada</dt><dd>{{ $order->usuario?->Direccion ?: 'No registrada' }}</dd><dt>Ciudad y país</dt><dd>{{ collect([$order->usuario?->Ciudad,$order->usuario?->Pais_Residencia])->filter()->join(', ') ?: 'No registrado' }}</dd><dt>Medio de pago</dt><dd>{{ $order->payment_method_label }}</dd><dt>Estado del pago</dt><dd>{{ $order->payment_status_label }}</dd></dl>
<p class="v20-note">Dirección de referencia de la cuenta. No hay servicio de domicilio ni dirección de entrega.</p></section>
<section class="v20-card"><h2>Actualizar preparación</h2><p><strong>Estado actual:</strong> <span class="v20-tag">{{ $order->order_status_label }}</span></p>
@if($order->order_status_label === 'Retirado')<div class="v20-success">El pedido figura como retirado. Es el último estado del flujo.</div>@else
@php
$allowed = match ($order->order_status_label) {
    'Sin seguimiento' => ['Recibido','Incidencia'],
    'Recibido' => ['En preparación','Incidencia'],
    'En preparación' => ['Listo para recoger','Incidencia'],
    'Listo para recoger' => ['Retirado','Incidencia'],
    'Incidencia' => ['Recibido','En preparación'],
    default => [],
};
@endphp
<form method="POST" action="{{ route('admin.orders.status.update',$order) }}" class="v20-edit">@csrf @method('PATCH')
<label>Nuevo estado<select name="estado" required><option value="">Seleccionar…</option>@foreach($allowed as $state)<option value="{{ $state }}" @selected(old('estado')===$state)>{{ $state }}</option>@endforeach</select></label>
<label>Observación para el cliente (opcional; obligatoria en incidencia)<textarea name="observacion" maxlength="400" rows="4" placeholder="Ej.: El pedido estará listo para retirar próximamente">{{ old('observacion',$order->Observacion_Pedido) }}</textarea></label>
<button type="submit" class="dash-btn primary">Guardar estado</button></form>
@endif
<p class="v20-note">Actualizado: {{ $order->Estado_Pedido_Actualizado_En?->format('d/m/Y H:i') ?? 'Sin seguimiento anterior' }}. No se altera el pago ni el inventario al cambiar de estado.</p></section></div>
<section class="v20-card"><h2>Artículos registrados</h2><div class="v20-tablewrap"><table><thead><tr><th>Producto</th><th>Unidades</th><th>Subtotal</th></tr></thead><tbody>
@forelse($order->items as $i)<tr><td>{{ $i->producto?->Nombre_Product ?? 'Producto #'.$i->ID_Product }}</td><td>{{ $i->Cantidad_Por_Product }}</td><td>${{ number_format((float)$i->Subtotal,0,',','.') }}</td></tr>@empty<tr><td colspan="3">Sin líneas registradas.</td></tr>@endforelse
</tbody></table></div><div class="v20-total">Total registrado: ${{ number_format((float)$order->Total_Compra,0,',','.') }} COP</div></section>
</main></body></html>
