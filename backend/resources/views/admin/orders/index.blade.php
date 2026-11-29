<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Gestión de pedidos | Eleven</title><link rel="stylesheet" href="{{ asset('css/eleven-dashboard.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-v20.css') }}"></head><body class="eleven-panel">
@include('admin.partials.topbar')
<main class="v20-shell">
<div class="v20-head"><div><span class="dash-eyebrow">ADMINISTRACIÓN · COMPRA</span><h1>Gestión de pedidos</h1><p>Consulta pedidos, revisa los datos del cliente y actualiza su preparación para retiro en tienda.</p></div><a href="{{ route('admin.dashboard',['panel'=>'ventas']) }}" class="dash-btn ghost">← Volver a Ventas</a></div>
@if($errors->any())<div class="v20-alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="GET" action="{{ route('admin.orders.index') }}" class="v20-filter">
<label>Desde <input type="date" name="desde" value="{{ $filters['desde'] ?? '' }}"></label>
<label>Hasta <input type="date" name="hasta" value="{{ $filters['hasta'] ?? '' }}"></label>
<label>Estado <select name="estado"><option value="">Todos los estados</option>@foreach(array_merge(\App\Models\Compra::ORDER_STATES,['Sin seguimiento']) as $estado)<option value="{{ $estado }}" @selected(($filters['estado']??'') === $estado)>{{ $estado }}</option>@endforeach</select></label>
<label>Cliente <input name="cliente" type="search" maxlength="100" placeholder="Nombre, documento o correo" value="{{ $filters['cliente'] ?? '' }}"></label>
<button type="submit" class="dash-btn primary">Aplicar filtros</button><a class="dash-btn ghost" href="{{ route('admin.orders.index') }}">Limpiar</a>
</form>
<section class="v20-card"><h2>{{ $orders->count() }} pedido(s) encontrados</h2><div class="v20-tablewrap"><table><thead><tr><th>Pedido</th><th>Fecha</th><th>Cliente</th><th>Dirección registrada</th><th>Estado del pedido</th><th>Estado de pago</th><th>Total COP</th><th>Ver</th></tr></thead><tbody>
@forelse($orders as $o)<tr><td><strong>#{{ $o->ID_Compra }}</strong></td><td>{{ $o->Fecha_Compra?->format('d/m/Y')??'—' }}</td><td>{{ $o->usuario ? trim($o->usuario->Nombre.' '.$o->usuario->Apellido) : 'Usuario no disponible' }}</td><td>{{ $o->usuario?->Direccion ?: 'Sin dirección' }}</td><td><span class="v20-tag">{{ $o->order_status_label }}</span></td><td>{{ $o->payment_status_label }}</td><td>${{ number_format((float)$o->Total_Compra,0,',','.') }}</td><td><a href="{{ route('admin.orders.show',$o) }}">Gestionar →</a></td></tr>
@empty<tr><td colspan="8">No se encontraron pedidos con esos filtros.</td></tr>@endforelse
</tbody></table></div></section>
<p class="v20-note">La dirección se consulta desde la cuenta del cliente; actualmente Eleven no ofrece domicilios. Los estados de preparación no confirman la recepción de pagos.</p>
</main></body></html>
