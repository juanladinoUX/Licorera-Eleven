<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard | Eleven</title><link rel="icon" href="{{ asset('imgs/eleven-emblema.png') }}" type="image/png">
<link rel="stylesheet" href="{{ asset('css/eleven-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-v19.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-v20.css') }}">
@if(session('show_admin_transition'))<link rel="stylesheet" href="{{ asset('css/eleven-transition.css') }}">@endif
</head><body class="eleven-panel">
@if(session('show_admin_transition'))
<div id="eleven-admin-entry" class="eleven-page-transition eleven-admin-entry" aria-hidden="true">
    <div class="eleven-transition-center" role="presentation">
        <span class="eleven-transition-emblem"><img src="{{ asset('imgs/eleven-emblema.png') }}" alt=""></span>
        <strong>ELEVEN</strong><span class="eleven-transition-tagline">PANEL ADMINISTRATIVO</span>
        <span class="eleven-transition-progress"></span>
    </div>
</div>
@endif
@include('admin.partials.topbar')
<div class="dash-shell">
<aside class="dash-sidebar" aria-label="Secciones del panel">
<span class="dash-sidebar-label">PANEL DE CONTROL</span>
<button type="button" class="dash-tab active" data-tab="resumen"><span>▦</span> Resumen</button>
<button type="button" class="dash-tab" data-tab="productos"><span>▤</span> Productos</button>
<button type="button" class="dash-tab" data-tab="estadisticas"><span>▥</span> Más vendidos</button>
<button type="button" class="dash-tab" data-tab="inventario"><span>◈</span> Inventario @if($lowStock)<span class="v19-count">{{ $lowStock }}</span>@endif</button>
<button type="button" class="dash-tab" data-tab="recetario"><span>✦</span> Recetario</button>
<button type="button" class="dash-tab" data-tab="usuarios"><span>♙</span> Usuarios</button>
<button type="button" class="dash-tab" data-tab="ventas"><span>▥</span> Ventas</button>
<a class="dash-tab v20-sidebar-link" href="{{ route('admin.orders.index') }}"><span>📦</span> Gestionar pedidos</a>
<a class="dash-tab v20-sidebar-link" href="{{ route('admin.reports.weekly') }}"><span>▦</span> Reporte semanal</a>
<button type="button" class="dash-tab" data-tab="reportes"><span>⇩</span> Reportes</button>
<div class="dash-side-note">Datos de <strong>MySQL · proyecto</strong>. Pedidos y productos gestionados en las tablas originales.</div>
</aside>
<main class="dash-main">
<div class="dash-heading"><div><span class="dash-eyebrow">CONTROL DE DATOS · ELEVEN</span><h1>Panel administrativo</h1><p>Indicadores, inventario, alertas y gestión de cuentas desde MySQL.</p></div>
<div class="v19-heading-actions"><button type="button" class="v19-stock-bell" data-open-stock aria-label="Mostrar alertas de existencias">🔔 Existencias @if($lowStock)<strong>{{ $lowStock }}</strong>@endif</button><div class="dash-live"><span class="live-dot"></span> Base MySQL</div></div></div>
@if(session('success'))<div class="dash-alert good" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="dash-alert error" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<section class="dash-section active" data-section="resumen">
<div class="dash-stat-grid">
<div class="dash-stat"><span class="dash-stat-tag">HISTORIAL DE COMPRAS</span><strong>${{ number_format($totalSales,0,',','.') }}</strong><small>Total de las compras que permanecen registradas</small><span class="stat-deco">↗</span></div>
<div class="dash-stat"><span class="dash-stat-tag">COMPRAS REGISTRADAS</span><strong>{{ number_format($purchaseCount,0,',','.') }}</strong><small>Registros actuales de la tabla compra</small><span class="stat-deco">▤</span></div>
<div class="dash-stat"><span class="dash-stat-tag">PROMEDIO HISTÓRICO</span><strong>${{ number_format($avgSale,0,',','.') }}</strong><small>Por compra registrada</small><span class="stat-deco">≈</span></div>
<div class="dash-stat"><span class="dash-stat-tag">USUARIOS ACTIVOS</span><strong>{{ $activeUsers }} <span class="stat-divider">/ {{ $userCount }}</span></strong><small>Datos de la tabla usuario</small><span class="stat-deco">♙</span></div>
</div>
<div class="dash-two-col">
<section class="dash-card chart-card"><div class="card-head"><div><span class="dash-eyebrow">TENDENCIA EN MYSQL</span><h2>Compras por mes</h2><p>Se suman únicamente los totales de <code>compra</code>, sin duplicar detalles.</p></div><span class="chart-chip">COP</span></div>
<div class="dash-chart" role="img" aria-label="Gráfico de compras registradas por mes en pesos colombianos">
@foreach($chart as $point)<div class="chart-column"><div class="chart-amount">{{ $point['revenue'] > 0 ? '$'.number_format($point['revenue']/1000,0,',','.').' mil' : '—' }}</div><div class="chart-track"><div class="chart-bar" style="height:{{ number_format(($point['revenue']/$maxRevenue)*100,2,'.','') }}%" title="{{ $point['key'] }}: ${{ number_format($point['revenue'],0,',','.') }} COP · {{ $point['count'] }} compras"></div></div><span>{{ $point['label'] }}</span></div>@endforeach
</div><p class="dash-footnote">Los 8 meses terminan en el último mes con registros dentro del filtro; las fechas pueden ser antiguas.</p></section>
<section class="dash-card side-summary"><div class="card-head"><div><span class="dash-eyebrow">RESUMEN DE INVENTARIO</span><h2>Estado del catálogo</h2></div></div>
<div class="inventory-number"><strong>{{ $productCount }}</strong><span>productos registrados</span></div>
<div class="dash-meter"><div style="width:{{ $productCount ? round($activeProducts/$productCount*100,1) : 0 }}%"></div></div>
<div class="dash-metric-line"><span>Productos activos</span><strong>{{ $activeProducts }}</strong></div>
<div class="dash-metric-line"><span>Por debajo del mínimo configurado</span><strong>{{ $lowStock }}</strong></div>
<div class="dash-metric-line"><span>Última fecha de compra</span><strong>{{ $latestSaleDate ? \Carbon\Carbon::parse($latestSaleDate)->format('d/m/Y') : 'Sin registros' }}</strong></div>
<button type="button" class="dash-btn primary full" data-go="inventario">Ver inventario</button></section>
</div>
<section class="dash-card v19-quick-card"><div class="card-head"><div><span class="dash-eyebrow">PRODUCTOS CON MOVIMIENTO</span><h2>Más vendidos</h2><p>Unidades registradas en los detalles de pedidos del periodo seleccionado.</p></div><button type="button" class="dash-btn ghost" data-go="estadisticas">Ver estadísticas</button></div>
<div class="v19-top-grid">
@forelse($bestsellers->take(3) as $rank => $item)
<div class="v19-top-item"><strong>#{{ $rank + 1 }}</strong><span>{{ $item->product_name }}</span><b>{{ number_format($item->units,0,',','.') }} uds.</b><small>{{ $item->order_count }} pedidos</small></div>
@empty <p>Sin pedidos de productos registrados para el período.</p> @endforelse
</div></section>
</section>
<section class="dash-section" data-section="productos">
<section class="dash-card"><div class="card-head"><div><span class="dash-eyebrow">TABLA MYSQL · productos</span><h2>Gestión de productos</h2><p>Edición del inventario y gestión de porcentajes y periodos de descuento. El precio final se aplica a los clientes mientras el descuento esté vigente.</p></div><a href="{{ route('admin.products.create') }}" class="dash-btn primary">+ Crear producto</a></div>
<label class="sr-only" for="findProducts">Buscar productos</label><input class="dash-search" id="findProducts" type="search" data-search="productTable" placeholder="Buscar producto por nombre o ID…">
<div class="dash-table-wrap"><table class="dash-table" id="productTable"><thead><tr><th>ID</th><th>Producto</th><th>Existencias / mínimo</th><th>Precio / descuento</th><th>Estado</th><th>Opciones</th></tr></thead><tbody>
@forelse($products as $p)<tr><td>#{{ $p->ID_Product }}</td><td><div class="table-product"><img src="{{ $p->imageUrl() }}" alt=""><strong>{{ $p->Nombre_Product }}</strong></div></td><td><strong>{{ $p->Stock_Product }} / {{ $p->Stock_Minimo }}</strong> @if($p->hasLowStock())<span class="v19-stock-status">{{ $p->Stock_Product <= 0 ? 'Agotado' : 'Bajo mínimo' }}</span>@endif</td><td><strong>Lista: ${{ number_format($p->effectivePriceCop(),0,',','.') }}</strong>
@if($p->discountPercent() > 0)<br><small>{{ $p->Nombre_Promocion ?: 'Descuento' }} · {{ $p->discountPercent() }} % · precio final: ${{ number_format($p->discountedPricePreviewCop(),0,',','.') }}</small>
@elseif((int)($p->Descuento_Porcentaje ?? 0) > 0)
<br><small>{{ $p->Descuento_Inicio && \Carbon\Carbon::today('America/Bogota')->toDateString() < $p->Descuento_Inicio->format('Y-m-d') ? 'Programado' : 'Finalizado o fuera de vigencia' }} ({{ $p->Descuento_Porcentaje }} %)</small>
@endif</td><td><span class="dash-pill {{ $p->Estado_Product ? 'on' : 'off' }}">{{ $p->Estado_Product ? 'Activo' : 'Inactivo' }}</span></td><td><div class="dash-actions"><a href="{{ route('admin.products.edit',$p) }}">Editar</a><form method="POST" action="{{ route('admin.products.toggle',$p) }}">@csrf @method('PATCH')<button type="submit">{{ $p->Estado_Product ? 'Desactivar' : 'Activar' }}</button></form></div></td></tr>
@empty<tr><td colspan="6">No hay productos registrados.</td></tr>@endforelse
</tbody></table></div><p class="dash-footnote">Mostrando hasta 30 productos. El resto permanece disponible en MySQL.</p></section>
</section>

<section class="dash-section" data-section="estadisticas">
<section class="dash-card"><div class="card-head"><div><span class="dash-eyebrow">ANÁLISIS DE PEDIDOS REGISTRADOS</span><h2>Productos más vendidos</h2><p>Ranking por unidades. La frecuencia mensual es una media de pedidos diferentes por mes del intervalo (no ventas confirmadas por un banco).</p></div></div>
<form method="GET" action="{{ route('admin.dashboard') }}" class="dash-filter"><input name="panel" type="hidden" value="estadisticas"><label>Desde<input type="date" name="desde" value="{{ $filters['desde'] ?? '' }}"></label><label>Hasta<input type="date" name="hasta" value="{{ $filters['hasta'] ?? '' }}"></label><button class="dash-btn primary" type="submit">Filtrar</button><a class="dash-btn ghost" href="{{ route('admin.dashboard', ['panel'=>'estadisticas']) }}">Restablecer</a></form>
<div class="dash-export-actions v19-export"><a class="dash-btn primary" href="{{ route('admin.reports.best-sellers.csv', $filters) }}">↓ CSV de productos vendidos</a><a class="dash-btn ghost" href="{{ route('admin.reports.best-sellers.pdf', $filters) }}">▣ PDF de productos vendidos</a></div>
<div class="dash-table-wrap"><table class="dash-table"><thead><tr><th>Posición</th><th>Producto</th><th>Unidades</th><th>Pedidos</th><th>Frecuencia / mes</th><th>Ingresos registrados</th><th>Último pedido</th></tr></thead><tbody>
@forelse($bestsellers as $rank => $item)
<tr><td><strong>#{{ $rank+1 }}</strong></td><td>{{ $item->product_name }}</td><td><strong>{{ number_format($item->units,0,',','.') }}</strong></td><td>{{ $item->order_count }}</td><td>{{ number_format($item->orders_per_month,2,',','.') }} pedidos/mes</td><td>${{ number_format($item->revenue,0,',','.') }}</td><td>{{ $item->last_order ? \Carbon\Carbon::parse($item->last_order)->format('d/m/Y') : '—' }}</td></tr>
@empty<tr><td colspan="7">No se registraron ventas de productos durante el período seleccionado.</td></tr>@endforelse
</tbody></table></div>
<p class="dash-footnote">El panel muestra hasta 15 productos. El CSV y PDF contienen todos los productos con ventas registradas. Los importes provienen de <code>product_compra.Subtotal</code> y pueden incluir pedidos pendientes de confirmación.</p>
</section></section>
<section class="dash-section" data-section="inventario">
<section class="dash-card"><div class="card-head"><div><span class="dash-eyebrow">CONSULTA DE EXISTENCIAS</span><h2>Reporte de inventario</h2><p>Stock actual y mínimo configurable por producto. Los valores de inventario usan el precio de lista y no los descuentos temporales.</p></div></div>
<div class="v19-inventory-stats"><div><span>Productos</span><strong>{{ number_format($productCount,0,',','.') }}</strong></div><div><span>Con stock bajo</span><strong>{{ $lowStock }}</strong></div><div><span>Valor total del inventario</span><strong>${{ number_format($inventoryValue,0,',','.') }}</strong></div></div>
<div class="dash-export-actions v19-export"><a href="{{ route('admin.reports.inventory.csv') }}" class="dash-btn primary">↓ Inventario CSV</a><a href="{{ route('admin.reports.inventory.pdf') }}" class="dash-btn ghost">▣ Inventario PDF</a><button type="button" class="dash-btn ghost" data-open-stock>🔔 Ver alertas</button></div>
<div class="dash-table-wrap"><table class="dash-table"><thead><tr><th>Producto</th><th>Stock actual</th><th>Mínimo</th><th>Estado</th><th>Valor de inventario</th><th>Editar</th></tr></thead><tbody>
@forelse($inventoryPreview as $p)<tr><td><div class="table-product"><img src="{{ $p->imageUrl() }}" loading="lazy" alt=""><strong>{{ $p->Nombre_Product }}</strong></div></td><td>{{ $p->Stock_Product }}</td><td>{{ $p->Stock_Minimo }}</td><td>@if($p->Stock_Product <= 0)<span class="v19-stock-status">Agotado</span>@elseif($p->hasLowStock())<span class="v19-stock-status">Bajo mínimo</span>@else<span class="dash-pill on">Disponible</span>@endif</td><td>${{ number_format((float)$p->Valor_Product * (int)$p->Stock_Product,0,',','.') }}</td><td><a href="{{ route('admin.products.edit',$p) }}">Editar</a></td></tr>
@empty<tr><td colspan="6">Sin productos.</td></tr>@endforelse
</tbody></table></div><p class="dash-footnote">Vista rápida de los 20 productos con menos existencias. Descarga CSV o PDF para consultar la totalidad del inventario.</p>
</section></section>
<section class="dash-section" data-section="recetario">
<section class="dash-card">
<div class="card-head"><div><span class="dash-eyebrow">TABLA MYSQL · recetas</span><h2>Gestión del recetario</h2><p>Administra las recetas, categorías e imágenes que se muestran en el sitio.</p></div><a class="dash-btn primary" href="{{ route('admin.recipes.create') }}">+ Nueva receta</a></div>
@if(!$recipesReady)<div class="dash-alert error">Falta la tabla <code>recetas</code>. Ejecuta solo su migración pendiente antes de crear recetas.</div>@endif
<label class="sr-only" for="findRecipes">Buscar recetas</label><input class="dash-search" type="search" id="findRecipes" data-search="recipeTable" placeholder="Buscar recetas por nombre o categoría…">
<div class="dash-table-wrap"><table class="dash-table" id="recipeTable"><thead><tr><th>ID</th><th>Receta</th><th>Categoría</th><th>Tiempo</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
@forelse($recipes as $recipe)
<tr><td>#{{ $recipe->ID_Receta }}</td><td><div class="table-product"><img src="{{ $recipe->imageUrl() }}" alt=""><strong>{{ $recipe->Nombre_Receta }}</strong></div></td><td>{{ $recipe->Categoria_Receta }}</td><td>{{ $recipe->Tiempo_Minutos }} min</td><td><span class="dash-pill {{ $recipe->Estado_Receta ? 'on' : 'off' }}">{{ $recipe->Estado_Receta ? 'Visible' : 'Oculta' }}</span></td>
<td><div class="dash-actions"><a href="{{ route('admin.recipes.edit', $recipe) }}">Editar</a>
<form method="POST" action="{{ route('admin.recipes.toggle', $recipe) }}">@csrf @method('PATCH')<button type="submit">{{ $recipe->Estado_Receta ? 'Ocultar' : 'Mostrar' }}</button></form>
<form method="POST" action="{{ route('admin.recipes.destroy', $recipe) }}" onsubmit="return confirm('¿Eliminar definitivamente esta receta?')">@csrf @method('DELETE')<button type="submit" class="danger">Eliminar</button></form></div></td></tr>
@empty<tr><td colspan="6">Aún no hay recetas registradas.</td></tr>@endforelse
</tbody></table></div><p class="dash-footnote">Las recetas desactivadas se conservan en MySQL, pero no aparecen en la vista pública.</p>
</section></section>
<section class="dash-section" data-section="usuarios">
<section class="dash-card"><div class="card-head"><div><span class="dash-eyebrow">TABLA MYSQL · usuario</span><h2>Administración de usuarios</h2><p>Crear, consultar, editar y desactivar cuentas, conservando su historial.</p></div><a class="dash-btn primary" href="{{ route('admin.users.create') }}">+ Nuevo usuario</a></div>
<div class="dash-toolbar"><label class="sr-only" for="findUsers">Buscar usuarios</label><input class="dash-search" type="search" id="findUsers" data-search="userTable" placeholder="Buscar por nombre, correo, rol o tipo…"><a href="{{ route('admin.reports.users') }}" class="dash-btn ghost">↓ CSV usuarios</a></div>
<div class="dash-table-wrap"><table id="userTable" class="dash-table"><thead><tr><th>ID</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Tipo de cliente</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
@forelse($users as $u)<tr><td>#{{ $u->ID_user }}</td><td><strong>{{ $u->Nombre }} {{ $u->Apellido }}</strong></td><td>{{ $u->Correo }}</td><td><span class="dash-role">{{ $u->Rol_User }}</span></td><td><span class="dash-customer-type">{{ $u->Rol_User === 'Cliente' ? ($tiposClientes[$u->ID_user] ?? 'Nuevo') : 'No aplica' }}</span></td><td><span class="dash-pill {{ $u->estado ? 'on' : 'off' }}">{{ $u->estado ? 'Activo' : 'Inactivo' }}</span></td><td><div class="dash-actions"><a href="{{ route('admin.users.edit',$u) }}">Editar</a><form method="POST" action="{{ route('admin.users.toggle',$u) }}">@csrf @method('PATCH')<button type="submit">{{ $u->estado ? 'Desactivar' : 'Activar' }}</button></form></div></td></tr>
@empty<tr><td colspan="7">No hay usuarios registrados.</td></tr>@endforelse
</tbody></table></div><p class="dash-footnote">Tipo de cliente basado en el número de compras registradas asociadas a su cuenta: Nuevo (0), Ocasional (1–2), Habitual (3–5) y Frecuente (6 o más). No se modifica la tabla usuario ni se usan estos datos para promociones.</p></section>
</section>
<section class="dash-section" data-section="ventas">
<section class="dash-card"><div class="card-head"><div><span class="dash-eyebrow">CONTROL EXTRAORDINARIO · compra y product_compra</span><h2>Ventas y pedidos</h2><p>Consulta los pedidos recibidos, actualiza sus estados de preparación y revisa el historial.</p></div><a href="{{ route('admin.orders.index') }}" class="dash-btn primary">📦 Gestionar pedidos y filtros</a></div>
<div class="dash-alert error">Eliminar una compra es irreversible y cambia los reportes y el historial del cliente. Realiza una copia de seguridad de MySQL antes de utilizar esta función.</div>
<div class="dash-table-wrap"><table class="dash-table"><thead><tr><th>ID compra</th><th>Fecha</th><th>Usuario</th><th>Total COP</th><th>Método de pago</th><th>Estado del pago</th><th>Estado del pedido</th><th>Acción excepcional</th></tr></thead><tbody>
@forelse($orders as $o)
<tr><td>#{{ $o->ID_Compra }}</td><td>{{ $o->Fecha_Compra?->format('d/m/Y') ?? '—' }}</td><td>{{ $o->usuario ? trim($o->usuario->Nombre.' '.$o->usuario->Apellido) : 'Usuario no encontrado' }}</td><td><strong>${{ number_format((float) $o->Total_Compra,0,',','.') }}</strong></td>
<td>{{ $o->payment_method_label }}</td><td>{{ $o->payment_status_label }}</td><td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->order_status_label }} →</a></td>
<td><details class="dash-cancel-details"><summary>Eliminar excepcionalmente</summary>
<form action="{{ route('admin.sales.destroy', $o->ID_Compra) }}" method="POST" class="dash-cancel-form" autocomplete="off">@csrf @method('DELETE')
<label>Motivo obligatorio (mínimo 15 caracteres)<textarea name="Motivo" required minlength="15" maxlength="255" rows="2" placeholder="Razón excepcional para eliminar esta compra"></textarea></label>
<label>Escribe exactamente <strong>ELIMINAR #{{ $o->ID_Compra }}</strong><input type="text" name="texto_confirmacion" required autocomplete="off" placeholder="ELIMINAR #{{ $o->ID_Compra }}" spellcheck="false"></label>
<label>Contraseña del administrador<input type="password" name="password" required autocomplete="current-password"></label>
<label class="dash-cancel-confirm"><input type="checkbox" required name="confirmar_eliminacion" value="1"> Entiendo que se eliminarán <code>compra</code> y sus detalles de <code>product_compra</code>, con restitución de stock, y que no podré deshacerlo.</label>
<button class="dash-btn ghost danger" type="submit">Eliminar compra definitivamente</button></form></details></td></tr>
@empty<tr><td colspan="8">Sin registros para el período consultado.</td></tr>@endforelse
</tbody></table></div><p class="dash-footnote">Se muestran 80 registros recientes. Si el total y las líneas no coinciden o hay datos históricos ambiguos, el borrado se bloquea. No se usa ninguna tabla adicional de anulaciones.</p></section>
</section>
<section class="dash-section" data-section="reportes">
<section class="dash-card"><div class="card-head"><div><span class="dash-eyebrow">ANÁLISIS Y EXPORTACIONES</span><h2>Informes y exportaciones</h2><p>Exportaciones de las tablas originales <code>compra</code> y <code>usuario</code>.</p></div></div>
<form method="GET" action="{{ route('admin.dashboard') }}" class="dash-filter"><input name="panel" type="hidden" value="reportes"><label>Desde<input type="date" name="desde" value="{{ $filters['desde'] ?? '' }}"></label><label>Hasta<input type="date" name="hasta" value="{{ $filters['hasta'] ?? '' }}"></label><button class="dash-btn primary" type="submit">Aplicar filtro</button><a class="dash-btn ghost" href="{{ route('admin.dashboard',['panel'=>'reportes']) }}">Limpiar</a></form>
<div class="dash-report-grid"><div class="dash-report"><span>▥</span><h3>Compras registradas</h3><p>Una fila por registro de <code>compra</code>, incluidos los pedidos históricos. Respeta el intervalo de fechas.</p><div class="dash-export-actions"><a class="dash-btn primary" href="{{ route('admin.reports.purchases', $filters) }}">↓ Descargar CSV</a><a class="dash-btn ghost" href="{{ route('admin.reports.purchases.pdf', $filters) }}">▣ Descargar PDF</a></div></div><div class="dash-report"><span>♙</span><h3>Usuarios</h3><p>Relación de cuentas y estados. Disponible solo para administradores autenticados.</p><div class="dash-export-actions"><a class="dash-btn ghost" href="{{ route('admin.reports.users') }}">↓ Descargar CSV</a><a class="dash-btn ghost" href="{{ route('admin.reports.users.pdf') }}">▣ Descargar PDF</a></div></div></div>
<div class="dash-report-grid v19-report-grid"><div class="dash-report"><span>▥</span><h3>Productos más vendidos</h3><p>Unidades, pedidos únicos, frecuencia mensual, ingresos y última fecha de venta.</p><div class="dash-export-actions"><a class="dash-btn primary" href="{{ route('admin.reports.best-sellers.csv', $filters) }}">↓ CSV</a><a class="dash-btn ghost" href="{{ route('admin.reports.best-sellers.pdf', $filters) }}">▣ PDF</a></div></div>
<div class="dash-report"><span>◈</span><h3>Inventario</h3><p>Existencias, stock mínimo, productos agotados, alertas y valor total del inventario.</p><div class="dash-export-actions"><a class="dash-btn primary" href="{{ route('admin.reports.inventory.csv') }}">↓ CSV</a><a class="dash-btn ghost" href="{{ route('admin.reports.inventory.pdf') }}">▣ PDF</a></div></div></div>
<div class="dash-report-grid"><div class="dash-report"><span>📅</span><h3>Informe semanal</h3><p>Más vendidos, menor rotación, valor de inventario actual y fechas de vencimiento. Exporta CSV o PDF por semana.</p><div class="dash-export-actions"><a class="dash-btn primary" href="{{ route('admin.reports.weekly') }}">Abrir informe semanal</a></div></div><div class="dash-report"><span>📦</span><h3>Pedidos recibidos</h3><p>Filtra por fecha, estado y cliente. Consulta la dirección registrada y actualiza la preparación para retiro en tienda.</p><div class="dash-export-actions"><a class="dash-btn primary" href="{{ route('admin.orders.index') }}">Gestionar pedidos</a></div></div></div>
<p class="dash-footnote">CSV UTF-8 con separador de punto y coma, compatible con Excel. Las fechas se aplican sobre <code>compra.Fecha_Compra</code>. La información es de práctica; evita difundir los datos personales exportados.</p>
</section></section>
</main></div>
<dialog class="v19-stock-dialog" id="v19-stock-dialog" aria-labelledby="v19-stock-title" data-signature="{{ $lowStockProducts->map(fn ($p) => $p->ID_Product.':'.$p->Stock_Product.':'.$p->Stock_Minimo)->join(',') }}">
<div class="v19-dialog-header"><div><span class="dash-eyebrow">ALERTA DE INVENTARIO</span><h2 id="v19-stock-title">🔔 Productos con existencias bajas</h2><p>Los productos de esta lista están por debajo de su mínimo configurado.</p></div><button type="button" class="v19-dialog-close" data-close-stock aria-label="Cerrar aviso">×</button></div>
@if($lowStockProducts->isEmpty())<p>¡Todo al día! No hay productos por debajo de su stock mínimo.</p>
@else<div class="v19-stock-list">@foreach($lowStockProducts->take(15) as $p)<div class="v19-stock-item"><img src="{{ $p->imageUrl() }}" alt="" loading="lazy"><div><strong>{{ $p->Nombre_Product }}</strong><span>{{ $p->Stock_Product }} disponibles · mínimo {{ $p->Stock_Minimo }}</span></div><a href="{{ route('admin.products.edit',$p) }}">Actualizar</a></div>@endforeach</div>
@if($lowStockProducts->count()>15)<p>Y {{ $lowStockProducts->count()-15 }} productos adicionales. Consulta el reporte completo de inventario.</p>@endif
@endif
<div class="v19-dialog-actions"><button type="button" class="dash-btn ghost" data-close-stock>Cerrar</button><button type="button" class="dash-btn primary" data-show-inventory>Ver inventario</button></div>
</dialog>
<script src="{{ asset('java/eleven-dashboard.js') }}" defer></script>
<script src="{{ asset('java/eleven-v19-stock.js') }}" defer></script>
</body></html>
