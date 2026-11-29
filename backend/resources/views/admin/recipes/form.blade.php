<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $recipe->exists ? 'Editar receta' : 'Nueva receta' }} | Eleven</title>
<link rel="icon" href="{{ asset('imgs/eleven-emblema.png') }}" type="image/png">
<link rel="stylesheet" href="{{ asset('css/estilos.iniciosesion.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-premium.css') }}">
<link rel="stylesheet" href="{{ asset('css/laravel-eleven.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-v5.css') }}">
</head><body>
@include('admin.partials.topbar')
<main class="pagina-formulario"><section class="tarjeta formulario-tarjeta">
<h1>{{ $recipe->exists ? 'Editar receta' : 'Nueva receta' }}</h1>
<p class="subtitulo">Los cambios se guardan en la tabla <code>recetas</code> y se reflejan en el recetario público.</p>
<div class="linea-dorada"></div>
@if($errors->any())<div class="mensaje-error" role="alert">@foreach($errors->all() as $message)<p>{{ $message }}</p>@endforeach</div>@endif
<form method="POST" enctype="multipart/form-data" action="{{ $recipe->exists ? route('admin.recipes.update',$recipe) : route('admin.recipes.store') }}" class="form-grid">
@csrf @if($recipe->exists) @method('PUT') @endif
<div class="grupo-formulario campo-completo"><label for="Nombre_Receta">Nombre de la receta</label><input id="Nombre_Receta" name="Nombre_Receta" maxlength="100" required value="{{ old('Nombre_Receta', $recipe->Nombre_Receta) }}"></div>
<div class="grupo-formulario campo-completo"><label for="Descripcion_Receta">Descripción (opcional)</label><textarea id="Descripcion_Receta" name="Descripcion_Receta" maxlength="500">{{ old('Descripcion_Receta', $recipe->Descripcion_Receta) }}</textarea></div>
<div class="grupo-formulario"><label for="Categoria_Receta">Categoría</label><select id="Categoria_Receta" name="Categoria_Receta" required>
@foreach(['Sin alcohol','Con alcohol','Jugo','Batido','Infusión','Otros'] as $cat)
<option value="{{ $cat }}" @selected(old('Categoria_Receta', $recipe->Categoria_Receta ?: 'Sin alcohol') === $cat)>{{ $cat }}</option>
@endforeach
</select></div>
<div class="grupo-formulario"><label for="Tiempo_Minutos">Tiempo de preparación (minutos)</label><input type="number" id="Tiempo_Minutos" name="Tiempo_Minutos" min="1" max="600" required value="{{ old('Tiempo_Minutos', $recipe->Tiempo_Minutos ?? 5) }}"></div>
<div class="grupo-formulario campo-completo"><label for="Ingredientes">Ingredientes (uno por línea)</label><textarea id="Ingredientes" name="Ingredientes" maxlength="4000" rows="6" required>{{ old('Ingredientes', $recipe->Ingredientes) }}</textarea></div>
<div class="grupo-formulario campo-completo"><label for="Preparacion">Preparación</label><textarea id="Preparacion" name="Preparacion" maxlength="5000" rows="7" required>{{ old('Preparacion', $recipe->Preparacion) }}</textarea></div>
<div class="grupo-formulario"><label for="Foto_Receta">Nombre de imagen existente (opcional)</label><input id="Foto_Receta" name="Foto_Receta" maxlength="150" value="{{ old('Foto_Receta', $recipe->Foto_Receta) }}" placeholder="receta.jpg"><small>Archivo dentro de <code>public/imgs/cocteles/</code>.</small></div>
<div class="grupo-formulario"><label for="foto_archivo">Cargar nueva fotografía</label><input type="file" id="foto_archivo" name="foto_archivo" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG o WebP · máximo 4 MB.</small></div>
<div class="grupo-formulario campo-completo"><div class="dash-recipe-preview"><img id="eleven-recipe-preview" src="{{ $recipe->imageUrl() }}" alt="Vista previa"><span id="eleven-recipe-status">{{ $recipe->exists ? 'Fotografía actual' : 'Vista previa de imagen de receta' }}</span></div></div>
<div class="grupo-formulario campo-completo"><label><input type="checkbox" name="Estado_Receta" value="1" @checked(old('Estado_Receta', $recipe->exists ? $recipe->Estado_Receta : true))> Mostrar receta en el recetario</label></div>
<div class="campo-completo"><button class="boton" type="submit">{{ $recipe->exists ? 'Guardar cambios' : 'Crear receta' }}</button><p class="texto-final"><a href="{{ route('admin.dashboard', ['panel' => 'recetario']) }}">← Volver al recetario administrativo</a></p></div>
</form></section></main>
<script>
(() => {
 const input = document.getElementById('foto_archivo');
 const preview = document.getElementById('eleven-recipe-preview');
 const status = document.getElementById('eleven-recipe-status');
 let objectUrl;
 if (!input || !preview || !status) return;
 input.addEventListener('change', () => {
   if (objectUrl) URL.revokeObjectURL(objectUrl);
   const file = input.files && input.files[0];
   if (!file || !file.type.startsWith('image/')) return;
   objectUrl = URL.createObjectURL(file);
   preview.src = objectUrl;
   status.textContent = file.name + ' · aún no guardada';
 });
})();
</script>
</body></html>
