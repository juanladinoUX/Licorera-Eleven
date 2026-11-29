<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Productos | Eleven</title>
<link rel="icon" href="<?php echo e(asset('imgs/Eleven1.png')); ?>" type="image/png">
<link rel="stylesheet" href="<?php echo e(asset('css/estilos.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/estilo_producto.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-premium.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/laravel-eleven.css')); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-fixes.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/eleven-info.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/eleven-list.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/eleven-catalog-display.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-transition.css')); ?>"><link rel="stylesheet" href="<?php echo e(asset('css/eleven-promo.css')); ?>">
</head><body>
<?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section class="products"><div class="container"><div class="section-header"><p class="section-subtitle">Inventario desde MySQL</p><h1 class="section-title">Nuestros productos</h1>
<p class="section-desc">Explora nuestra selección, encuentra tus favoritos y consulta la disponibilidad.</p>
<form action="<?php echo e(route('products.index')); ?>" method="GET" class="eleven-search"><input name="q" placeholder="Buscar producto..." value="<?php echo e(request('q')); ?>" maxlength="80" aria-label="Buscar producto"><button class="btn btn-primary" type="submit">Buscar</button></form>
</div>
<?php echo $__env->make('partials.promo-banner', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="category-pills">
<?php $__currentLoopData = ['Todos','Cerveza','Whisky','Aguardiente','Ron','Vodka','Tequilas','Ginebras','Otros']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<a class="pill <?php echo e(((($category ?: 'Todos') === $c) && !($c === 'Todos' && $onlyOffers)) ? 'active' : ''); ?>" href="<?php echo e(route('products.index', array_filter(['categoria' => $c === 'Todos' ? null : $c,'q' => request('q'),'oferta' => ($c !== 'Todos' && $onlyOffers) ? 1 : null]))); ?>"><?php echo e($c); ?></a>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<a class="pill <?php echo e($onlyOffers ? 'active' : ''); ?>" href="<?php echo e(route('products.index', array_filter(['categoria' => $category ?: null,'q' => request('q'),'oferta' => $onlyOffers ? null : 1]))); ?>">🔥 En oferta</a>
</div>
<?php if(!$databaseReady): ?><p class="eleven-alert">MySQL todavía no está conectado o falta importar <code>proyecto.sql</code>. Puedes revisar el diseño y configurar la BD después.</p><?php endif; ?>
<div class="product-grid">
<?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<article class="product-card"><div class="product-img"><img src="<?php echo e($product->imageUrl()); ?>" alt="<?php echo e($product->Nombre_Product); ?>"><?php echo $__env->make('partials.catalog-save-button', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
<div class="product-info"><span class="product-tag"><?php echo e($product->Stock_Product); ?> en inventario · <?php echo e($product->category); ?></span>
<h2 class="product-title"><?php echo e($product->Nombre_Product); ?></h2>
<p class="product-desc"><?php echo e($product->Descripcion_Product); ?></p>
<div class="product-footer"><?php echo $__env->make('partials.product-price', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
</div></article>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="eleven-empty">No hay productos disponibles con estos filtros.</p>
<?php endif; ?>
</div>
</div></section><footer class="eleven-footer"><div class="container">© 2026 Eleven. Todos los derechos reservados. <a href="<?php echo e(route('home')); ?>">Volver al inicio</a></div></footer>
<?php echo $__env->make('partials.saved-list', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script src="<?php echo e(asset('java/catalog-list.js')); ?>" defer></script>
<script src="<?php echo e(asset('java/script.js')); ?>" defer></script><?php echo $__env->make('partials.page-transition', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body></html>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/productos.blade.php ENDPATH**/ ?>