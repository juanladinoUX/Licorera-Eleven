<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reporte semanal | Eleven</title>
<link rel="stylesheet" href="{{ asset('css/eleven-dashboard.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-v20.css') }}"></head><body class="eleven-panel">
@include('admin.partials.topbar')
<main class="v20-shell">
<div class="v20-head"><div><span class="dash-eyebrow">ANÁLISIS SEMANAL · ELEVEN</span><h1>Reporte semanal</h1><p>Del <strong>{{ \Carbon\Carbon::parse($start)->format('d/m/Y') }}</strong> al <strong>{{ \Carbon\Carbon::parse($end)->format('d/m/Y') }}</strong> (lunes a domingo).</p></div><a class="dash-btn ghost" href="{{ route('admin.dashboard',['panel'=>'reportes']) }}">← Panel de reportes</a></div>
@if($errors->any())<div class="v20-alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form class="v20-filter" method="GET" action="{{ route('admin.reports.weekly') }}"><label>Seleccionar fecha de la semana <input type="date" name="semana" value="{{ request('semana', $start) }}"></label><button class="dash-btn primary" type="submit">Consultar semana</button><a class="dash-btn ghost" href="{{ route('admin.reports.weekly.csv',['semana'=>request('semana',$start)]) }}">↓ CSV completo</a><a class="dash-btn ghost" href="{{ route('admin.reports.weekly.pdf',['semana'=>request('semana',$start)]) }}">▣ PDF completo</a></form>
<div class="v20-metrics"><div><small>Pedidos registrados esa semana</small><strong>{{ number_format($weeklyOrders,0,',','.') }}</strong></div><div><small>Unidades registradas esa semana</small><strong>{{ number_format($products->sum('unidades'),0,',','.') }}</strong></div><div><small>Valor del inventario actual</small><strong>${{ number_format($inventoryValue,0,',','.') }}</strong></div><div><small>Productos próximos a vencer o vencidos</small><strong>{{ $expiring->count() }}</strong></div></div>
<div class="v20-columns"><section class="v20-card"><h2>🏆 Productos más vendidos</h2><p>Ordenados por unidades en pedidos registrados durante la semana.</p><div class="v20-tablewrap"><table><thead><tr><th>Producto</th><th>Unidades</th><th>Pedidos</th><th>Importe COP</th></tr></thead><tbody>
@forelse($top as $p)<tr><td>{{ $p->Nombre_Product }}</td><td>{{ $p->unidades }}</td><td>{{ $p->pedidos }}</td><td>${{ number_format($p->valor_registrado,0,',','.') }}</td></tr>@empty<tr><td colspan="4">Sin pedidos de productos durante esta semana.</td></tr>@endforelse
</tbody></table></div></section>
<section class="v20-card"><h2>📉 Productos de menor rotación</h2><p>Incluye productos con cero unidades registradas durante la semana.</p><div class="v20-tablewrap"><table><thead><tr><th>Producto</th><th>Unidades</th><th>Stock actual</th></tr></thead><tbody>
@forelse($slow as $p)<tr><td>{{ $p->Nombre_Product }}</td><td>{{ $p->unidades }}</td><td>{{ $p->Stock_Product }}</td></tr>@empty<tr><td colspan="3">No hay productos en inventario.</td></tr>@endforelse
</tbody></table></div></section></div>
<section class="v20-card"><h2>⏳ Vencimientos y alertas</h2><p>Se consideran próximas a vencer las fechas entre hoy y los próximos 30 días. También aparecen productos vencidos con existencias.</p>
<div class="v20-tablewrap"><table><thead><tr><th>Producto</th><th>Foto</th><th>Unidades</th><th>Fecha de vencimiento</th><th>Alerta</th><th>Administrar</th></tr></thead><tbody>
@forelse($expiring as $p)<tr><td>{{ $p->Nombre_Product }}</td><td><img class="v20-thumb" src="{{ $p->image_url }}" alt=""></td><td>{{ $p->Stock_Product }}</td><td>{{ $p->Fecha_Vencimiento }}</td><td><span class="v20-tag {{ $p->vencimiento === 'Vencido' ? 'danger' : 'warn' }}">{{ $p->vencimiento }}</span></td><td><a href="{{ route('admin.products.edit',$p->ID_Product) }}">Editar fecha</a></td></tr>
@empty<tr><td colspan="6">No hay productos con vencimiento registrado dentro de los próximos 30 días.</td></tr>@endforelse
</tbody></table></div></section>
<p class="v20-note">El ranking y la rotación corresponden al periodo elegido; el stock y su valor muestran la situación actual, no un inventario histórico. Una fecha por producto no sustituye el seguimiento de lotes individuales. Los pedidos registrados no necesariamente representan pagos verificados.</p>
</main></body></html>
