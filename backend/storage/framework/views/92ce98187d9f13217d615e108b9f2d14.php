<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Recetario | Eleven</title>
<link rel="icon" href="<?php echo e(asset('imgs/Eleven1.png')); ?>" type="image/png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/estilos.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/recetario.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-premium.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/laravel-eleven.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-fixes.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-transition.css')); ?>">
</head><body class="recetario-page">
<?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main><section class="recetario-hero"><div class="container"><span class="recetario-kicker">Eleven · Recetas en MySQL</span><h1 class="recetario-title">Recetario <span>Eleven</span></h1><p class="recetario-intro">Consulta las recetas, categorías y preparaciones almacenadas en la tabla <strong>recetas</strong>.</p></div></section>
<section class="recetario-toolbar" aria-label="Filtros del recetario"><div class="container recetario-filters" role="group" aria-label="Categorías">
<button type="button" class="receta-filtro active" data-recipe-filter="Todos" aria-pressed="true">Todos</button>
<?php $__currentLoopData = ['Sin alcohol','Con alcohol','Jugo','Batido','Infusión','Otros']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<button type="button" class="receta-filtro" data-recipe-filter="<?php echo e($category); ?>" aria-pressed="false"><?php echo e($category); ?></button>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<label for="buscarReceta" class="sr-only">Buscar recetas</label><input id="buscarReceta" type="search" placeholder="Buscar receta…" autocomplete="off">
</div></section>
<section class="container eleven-recetas">
<?php if(!$databaseReady): ?><p class="eleven-alert">La tabla <code>recetas</code> todavía no está instalada. Importa tu base <code>proyecto.sql</code> y ejecuta <code>php artisan migrate --force</code> para crear el recetario.</p><?php endif; ?>
<div class="recetas-grid">
<?php $__empty_1 = true; $__currentLoopData = $recipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<article class="receta-card visible" data-recipe-category="<?php echo e($recipe->Categoria_Receta); ?>" data-recipe-name="<?php echo e($recipe->Nombre_Receta); ?>"><div class="receta-imagen"><img src="<?php echo e($recipe->imageUrl()); ?>" alt="<?php echo e($recipe->Nombre_Receta); ?>"><span class="receta-badge"><?php echo e($recipe->Categoria_Receta); ?></span></div>
<div class="receta-body"><h2 class="receta-title"><?php echo e($recipe->Nombre_Receta); ?></h2><p class="receta-description"><?php echo e($recipe->Descripcion_Receta); ?></p>
<div class="receta-columns"><div class="receta-seccion"><h4>Ingredientes</h4><ul><?php $__currentLoopData = preg_split('/\r?\n/', $recipe->Ingredientes ?: ''); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(trim($ingredient) !== ''): ?><li><?php echo e($ingredient); ?></li><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
<div class="receta-seccion"><h4>Preparación</h4><p class="receta-preparacion"><?php echo e($recipe->Preparacion); ?></p></div></div>
<div class="receta-footer"><span><?php echo e($recipe->Categoria_Receta); ?></span><span><?php echo e($recipe->Tiempo_Minutos); ?> minutos</span></div></div></article>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="eleven-empty">No hay recetas disponibles. Ejecuta <code>php artisan db:seed --class=RecetasSeeder</code> después de la migración.</p> <?php endif; ?>
</div><p id="recetas-sin-coincidencias" class="eleven-empty" hidden>No se encontraron recetas para ese filtro.</p></section></main>
<footer class="eleven-footer"><div class="container">© Eleven · Recetario · <a href="<?php echo e(route('home')); ?>">Inicio</a></div></footer>
<script src="<?php echo e(asset('java/script.js')); ?>" defer></script><script src="<?php echo e(asset('java/eleven-recipe-filters.js')); ?>" defer></script>
<?php echo $__env->make('partials.page-transition', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body></html>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v21_API_REST_Laravel12\LicoreraElevenLaravel\resources\views/recetario.blade.php ENDPATH**/ ?>