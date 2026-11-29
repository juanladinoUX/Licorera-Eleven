<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $product->exists?'Editar':'Agregar' }} producto | Eleven</title>
<link rel="stylesheet" href="{{ asset('css/estilos.iniciosesion.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-premium.css') }}"><link rel="stylesheet" href="{{ asset('css/laravel-eleven.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-dashboard.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-v5.css') }}"></head>
<body>@include('admin.partials.topbar')<main class="pagina-formulario"><section class="tarjeta formulario-tarjeta"><h1>{{ $product->exists ? 'Editar producto' : 'Nuevo producto' }}</h1><p class="subtitulo">Administra los datos y la disponibilidad de este producto.</p><div class="linea-dorada"></div>
@if($errors->any())<div class="mensaje-error" role="alert">@foreach($errors->all() as $message)<p>{{ $message }}</p>@endforeach</div>@endif
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="form-grid">@csrf @if($product->exists)@method('PUT')@endif
<div class="grupo-formulario"><label for="Nombre_Product">Nombre (máx. 50)</label><input id="Nombre_Product" name="Nombre_Product" maxlength="50" required value="{{ old('Nombre_Product', $product->Nombre_Product) }}"></div>
<div class="grupo-formulario"><label for="Valor_Product">Precio COP</label><input id="Valor_Product" type="number" name="Valor_Product" step="0.01" min="0" max="99999999.99" required value="{{ old('Valor_Product', $product->Valor_Product) }}"></div>
<div class="grupo-formulario"><label for="Descuento_Porcentaje">Descuento (%) · solo sin alcohol</label><input id="Descuento_Porcentaje" type="number" name="Descuento_Porcentaje" step="1" min="0" max="95" value="{{ old('Descuento_Porcentaje', $product->Descuento_Porcentaje ?? 0) }}"><small>Se aplica automáticamente en catálogo, carrito y resumen del pedido solo durante las fechas vigentes. Valor predeterminado: 0 %.</small></div>
<div class="grupo-formulario"><label for="Nombre_Promocion">Nombre de la promoción</label><input id="Nombre_Promocion" type="text" name="Nombre_Promocion" maxlength="70" placeholder="Promoción de Navidad" value="{{ old('Nombre_Promocion', $product->Nombre_Promocion ?? '') }}"><small>Opcional. Solo se muestra si el descuento está activo.</small></div>
<div class="grupo-formulario"><label for="Descuento_Inicio">Inicio del descuento</label><input id="Descuento_Inicio" type="date" name="Descuento_Inicio" value="{{ old('Descuento_Inicio', $product->Descuento_Inicio?->format('Y-m-d') ?? '') }}"><small>El descuento comienza a las 00:00 del día indicado (hora de Colombia).</small></div>
<div class="grupo-formulario"><label for="Descuento_Fin">Fin del descuento</label><input id="Descuento_Fin" type="date" name="Descuento_Fin" value="{{ old('Descuento_Fin', $product->Descuento_Fin?->format('Y-m-d') ?? '') }}"><small>El descuento termina a las 23:59 del día indicado y se desactiva automáticamente.</small></div>
<div class="grupo-formulario"><label for="Es_Sin_Alcohol"><input id="Es_Sin_Alcohol" type="checkbox" name="Es_Sin_Alcohol" value="1" @checked(old('Es_Sin_Alcohol', $product->Es_Sin_Alcohol ?? false))> Producto SIN alcohol</label><small>Activa esta casilla solo para bebidas realmente sin alcohol.</small></div>
<div class="grupo-formulario"><label for="Stock_Product">Stock</label><input id="Stock_Product" type="number" name="Stock_Product" min="0" max="2147483647" required value="{{ old('Stock_Product', $product->Stock_Product ?? 0) }}"></div>
<div class="grupo-formulario"><label for="Foto_Product">Nombre de imagen existente (opcional)</label><input id="Foto_Product" name="Foto_Product" maxlength="256" value="{{ old('Foto_Product', $product->Foto_Product) }}" placeholder="foto.jpg"><small>Si la imagen ya está en <code>public/imgs/</code>, escribe únicamente su nombre.</small></div>
<div class="grupo-formulario"><label for="foto_archivo">Seleccionar imagen nueva (opcional)</label><input id="foto_archivo" type="file" name="foto_archivo" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG o WebP · máximo 4 MB. Si seleccionas una imagen, reemplaza el nombre escrito arriba.</small></div>
<div class="grupo-formulario campo-completo"><div class="eleven-image-preview"><img id="eleven-photo-preview" src="{{ $product->imageUrl() }}" alt="Vista previa actual de la imagen del registro"><div><strong>Vista previa</strong><span id="eleven-photo-status">{{ $product->exists ? 'Imagen actual del registro' : 'Imagen neutral hasta que selecciones otra' }}</span></div></div></div>
<div class="grupo-formulario campo-completo"><label for="Descripcion_Product">Descripción (máx. 256)</label><textarea id="Descripcion_Product" name="Descripcion_Product" maxlength="256">{{ old('Descripcion_Product', $product->Descripcion_Product) }}</textarea></div>
<div class="grupo-formulario"><label for="Estado_Product"><input id="Estado_Product" type="checkbox" name="Estado_Product" value="1" @checked(old('Estado_Product', $product->exists ? $product->Estado_Product : true))> Mostrar producto en el catálogo</label></div>
<div class="campo-completo"><button class="boton" type="submit">Guardar cambios</button><p class="texto-final"><a href="{{ route('admin.dashboard') }}">← Volver al panel</a></p></div>
</form></section></main>
<script>
(() => {
  const input = document.getElementById('foto_archivo');
  const image = document.getElementById('eleven-photo-preview');
  const status = document.getElementById('eleven-photo-status');
  let previousUrl = null;
  if (!input || !image || !status) return;
  input.addEventListener('change', () => {
    if (previousUrl) URL.revokeObjectURL(previousUrl);
    const file = input.files && input.files[0];
    if (file && file.type.startsWith('image/')) {
      previousUrl = URL.createObjectURL(file);
      image.src = previousUrl;
      status.textContent = file.name + ' · vista previa (aún no guardada)';
    } else {
      previousUrl = null;
      status.textContent = 'Selecciona JPG, PNG o WebP (máximo 4 MB)';
    }
  });
})();
</script>
</body></html>
