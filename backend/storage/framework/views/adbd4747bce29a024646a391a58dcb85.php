<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Iniciar sesión | Eleven</title>
    <link rel="icon" href="<?php echo e(asset('imgs/eleven-emblema.png')); ?>" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/estilos.iniciosesion.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/eleven-premium.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/laravel-eleven.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/eleven-fixes.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/eleven-auth-feedback.css')); ?>">
</head>
<body>
<main class="pagina-formulario">
    <section class="tarjeta tarjeta-pequena formulario-tarjeta">
        <a class="auth-logo-link" href="<?php echo e(route('home')); ?>" aria-label="Volver al inicio">
            <img src="<?php echo e(asset('imgs/eleven-emblema.png')); ?>" class="auth-logo" alt="Logo Eleven">
        </a>
        <h1>Iniciar sesión</h1>
        <p class="subtitulo"><i class="fa-solid fa-user-lock" aria-hidden="true"></i> Accede con tu correo y contraseña.</p>
        <div class="linea-dorada"></div>
        <?php if($errors->any()): ?><p class="eleven-login-error" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php echo e($errors->first()); ?></p><?php endif; ?>
        <?php if(session('success') && !session('register_success')): ?><p class="mensaje-exito" role="status"><?php echo e(session('success')); ?></p><?php endif; ?>
        <form method="POST" action="<?php echo e(route('login.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="grupo-formulario"><label for="email">Correo electrónico</label><input id="email" type="email" name="email" value="<?php echo e(old('email', session('registered_email', ''))); ?>" required autocomplete="email"></div>
            <div class="grupo-formulario"><label for="password">Contraseña</label><div class="campo-password"><input id="password" type="password" name="password" required autocomplete="current-password"><button type="button" class="boton-ojo" data-password-toggle="password" aria-controls="password" aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar contraseña"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></div></div>
            <button class="boton" type="submit">Iniciar sesión</button>
            <p class="texto-final">¿No tienes cuenta? <a href="<?php echo e(route('register')); ?>">Crear cuenta</a></p>
            <p class="texto-final"><a href="<?php echo e(route('password.help')); ?>">Recuperar contraseña</a> · <a href="<?php echo e(route('home')); ?>">Inicio</a></p>
        </form>
    </section>
</main>
<?php if(session('register_success')): ?>
    <dialog class="eleven-auth-dialog eleven-dialog-success" id="eleven-auth-dialog" data-register-success aria-labelledby="auth-dialog-title" aria-describedby="auth-dialog-description">
        <div class="eleven-dialog-top"><div class="eleven-dialog-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></div><button type="button" class="eleven-dialog-x" data-auth-dismiss aria-label="Cerrar aviso"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
        <h2 id="auth-dialog-title">¡Usuario registrado correctamente!</h2>
        <p id="auth-dialog-description">Tu cuenta se creó con éxito. Ahora inicia sesión con tu correo y la contraseña que elegiste.</p>
        <button type="button" class="eleven-dialog-action" data-auth-dismiss>Continuar al inicio de sesión</button>
    </dialog>
<?php endif; ?>
<script src="<?php echo e(asset('java/eleven-password-toggle.js')); ?>" defer></script>
<script src="<?php echo e(asset('java/eleven-auth-feedback.js')); ?>" defer></script>
</body></html>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/login.blade.php ENDPATH**/ ?>