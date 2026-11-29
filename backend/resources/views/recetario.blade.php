<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Recetario | Eleven</title>
<link rel="icon" href="{{ asset('imgs/Eleven1.png') }}" type="image/png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/recetario.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-premium.css') }}">
<link rel="stylesheet" href="{{ asset('css/laravel-eleven.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-fixes.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-transition.css') }}">
</head><body class="recetario-page">
@include('partials.navbar')
<main><section class="recetario-hero"><div class="container"><span class="recetario-kicker">Eleven · Recetas en MySQL</span><h1 class="recetario-title">Recetario <span>Eleven</span></h1><p class="recetario-intro">Consulta las recetas, categorías y preparaciones almacenadas en la tabla <strong>recetas</strong>.</p></div></section>
<section class="recetario-toolbar" aria-label="Filtros del recetario"><div class="container recetario-filters" role="group" aria-label="Categorías">
<button type="button" class="receta-filtro active" data-recipe-filter="Todos" aria-pressed="true">Todos</button>
@foreach(['Sin alcohol','Con alcohol','Jugo','Batido','Infusión','Otros'] as $category)
<button type="button" class="receta-filtro" data-recipe-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>
@endforeach
<label for="buscarReceta" class="sr-only">Buscar recetas</label><input id="buscarReceta" type="search" placeholder="Buscar receta…" autocomplete="off">
</div></section>
<section class="container eleven-recetas">
@if(!$databaseReady)<p class="eleven-alert">La tabla <code>recetas</code> todavía no está instalada. Importa tu base <code>proyecto.sql</code> y ejecuta <code>php artisan migrate --force</code> para crear el recetario.</p>@endif
<div class="recetas-grid">
@forelse($recipes as $recipe)
<article class="receta-card visible" data-recipe-category="{{ $recipe->Categoria_Receta }}" data-recipe-name="{{ $recipe->Nombre_Receta }}"><div class="receta-imagen"><img src="{{ $recipe->imageUrl() }}" alt="{{ $recipe->Nombre_Receta }}"><span class="receta-badge">{{ $recipe->Categoria_Receta }}</span></div>
<div class="receta-body"><h2 class="receta-title">{{ $recipe->Nombre_Receta }}</h2><p class="receta-description">{{ $recipe->Descripcion_Receta }}</p>
<div class="receta-columns"><div class="receta-seccion"><h4>Ingredientes</h4><ul>@foreach(preg_split('/\r?\n/', $recipe->Ingredientes ?: '') as $ingredient)@if(trim($ingredient) !== '')<li>{{ $ingredient }}</li>@endif @endforeach</ul></div>
<div class="receta-seccion"><h4>Preparación</h4><p class="receta-preparacion">{{ $recipe->Preparacion }}</p></div></div>
<div class="receta-footer"><span>{{ $recipe->Categoria_Receta }}</span><span>{{ $recipe->Tiempo_Minutos }} minutos</span></div></div></article>
@empty <p class="eleven-empty">No hay recetas disponibles. Ejecuta <code>php artisan db:seed --class=RecetasSeeder</code> después de la migración.</p> @endforelse
</div><p id="recetas-sin-coincidencias" class="eleven-empty" hidden>No se encontraron recetas para ese filtro.</p></section></main>
<footer class="eleven-footer"><div class="container">© Eleven · Recetario · <a href="{{ route('home') }}">Inicio</a></div></footer>
<script src="{{ asset('java/script.js') }}" defer></script><script src="{{ asset('java/eleven-recipe-filters.js') }}" defer></script>
@include('partials.page-transition')
</body></html>
