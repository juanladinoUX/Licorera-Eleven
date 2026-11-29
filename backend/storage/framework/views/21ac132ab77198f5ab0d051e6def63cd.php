<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title', 'Eleven'); ?> · Eleven</title>
<link rel="icon" href="<?php echo e(asset('imgs/eleven-emblema.png')); ?>" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" href="<?php echo e(asset('css/estilos.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-premium.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/laravel-eleven.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-fixes.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-checkout-theme.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-orders.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-payment.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-v20.css')); ?>">
</head>
<body class="ed-body">
<?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main class="ed-shell ed-main">
<?php if($errors->any()): ?><div class="ed-feedback error" role="alert"><strong>Revisa estos datos:</strong><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
<?php if(session('order_error')): ?><div class="ed-feedback error" role="alert"><?php echo e(session('order_error')); ?></div><?php endif; ?>
<?php echo $__env->yieldContent('content'); ?>
</main>
<footer class="ed-footer"><div class="ed-shell">ELEVEN · Pedidos y atención al cliente</div></footer>
<script src="<?php echo e(asset('java/script.js')); ?>" defer></script>
</body></html>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/orders/layout.blade.php ENDPATH**/ ?>