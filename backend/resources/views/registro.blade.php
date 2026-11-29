<!doctype html>
<html lang="es" data-today-bogota="{{ \Carbon\Carbon::today('America/Bogota')->format('Y-m-d') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta | Eleven</title>
    <link rel="icon" href="{{ asset('imgs/eleven-emblema.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/estilos.iniciosesion.css') }}">
    <link rel="stylesheet" href="{{ asset('css/eleven-premium.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel-eleven.css') }}">
    <link rel="stylesheet" href="{{ asset('css/eleven-fixes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/eleven-auth-feedback.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-v19.css') }}">
</head>
<body>
<main class="pagina-formulario">
    <section class="tarjeta formulario-tarjeta">
        <a class="auth-logo-link" href="{{ route('home') }}" aria-label="Volver al inicio">
            <img src="{{ asset('imgs/eleven-emblema.png') }}" class="auth-logo" alt="Logo Eleven">
        </a>
        <h1>Crear cuenta</h1>
        <p class="subtitulo"><i class="fa-solid fa-user-plus" aria-hidden="true"></i> Completa tus datos para crear tu cuenta Eleven.</p>
        <div class="linea-dorada"></div>

        <form id="eleven-register-form" action="{{ route('register.store') }}" method="POST" class="form-grid" novalidate>
            @csrf
            <div class="grupo-formulario"><label for="Nombre">Nombre</label><input type="text" id="Nombre" name="Nombre" minlength="3" maxlength="20" value="{{ old('Nombre') }}" required autocomplete="given-name"></div>
            <div class="grupo-formulario"><label for="Apellido">Apellido</label><input type="text" id="Apellido" name="Apellido" minlength="3" maxlength="20" value="{{ old('Apellido') }}" required autocomplete="family-name"></div>
            <div class="grupo-formulario"><label for="Tipo_Documento">Tipo de documento</label><select id="Tipo_Documento" name="Tipo_Documento" required><option value="CC" @selected(old('Tipo_Documento','CC') === 'CC')>Cédula de ciudadanía</option><option value="CE" @selected(old('Tipo_Documento') === 'CE')>Cédula de extranjería</option></select></div>
            <div class="grupo-formulario"><label for="N_Documento">Número de documento</label><input type="text" id="N_Documento" name="N_Documento" minlength="5" maxlength="20" pattern="[A-Za-z0-9]{5,20}" value="{{ old('N_Documento') }}" required autocomplete="off"><small>Entre 5 y 20 caracteres, sin puntos ni espacios.</small></div>
            <div class="grupo-formulario"><label for="Fecha_Nacimiento">Fecha de nacimiento</label><input type="date" id="Fecha_Nacimiento" name="Fecha_Nacimiento" max="{{ \Carbon\Carbon::today('America/Bogota')->subYears(18)->format('Y-m-d') }}" min="1900-01-01" value="{{ old('Fecha_Nacimiento') }}" required><small>Acceso reservado para personas mayores de 18 años.</small></div>
            <div class="grupo-formulario"><label for="edad-vista">Edad calculada</label><input type="text" id="edad-vista" readonly placeholder="Se calcula al elegir la fecha" aria-live="polite"></div>
            <div class="grupo-formulario"><label for="Telefono">Teléfono</label><input type="tel" id="Telefono" name="Telefono" maxlength="20" value="{{ old('Telefono') }}" required autocomplete="tel" placeholder="300 1234567"></div>
            <div class="grupo-formulario"><label for="Ciudad">Ciudad de residencia</label><input type="text" id="Ciudad" name="Ciudad" maxlength="80" value="{{ old('Ciudad') }}" required autocomplete="address-level2"></div>
            <div class="grupo-formulario"><label for="Pais_Residencia">País de residencia</label><input type="text" id="Pais_Residencia" name="Pais_Residencia" maxlength="80" value="{{ old('Pais_Residencia','Colombia') }}" required autocomplete="country-name"></div>
            <div class="grupo-formulario"><label for="Correo">Correo electrónico</label><input type="email" id="Correo" name="Correo" maxlength="50" value="{{ old('Correo') }}" required autocomplete="email"></div>
            <div class="grupo-formulario"><label for="Direccion">Dirección</label><input type="text" id="Direccion" name="Direccion" minlength="5" maxlength="50" value="{{ old('Direccion') }}" required autocomplete="street-address"></div>
            <div class="grupo-formulario"><label for="password">Contraseña</label><div class="campo-password"><input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"><button type="button" class="boton-ojo" data-password-toggle="password" aria-controls="password" aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar contraseña"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></div><small>Mínimo 8 caracteres, mayúscula, minúscula y número.</small></div>
            <div class="grupo-formulario"><label for="password_confirmation">Confirmar contraseña</label><div class="campo-password"><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"><button type="button" class="boton-ojo" data-password-toggle="password_confirmation" aria-controls="password_confirmation" aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar contraseña"><i class="fa-solid fa-eye" aria-hidden="true"></i></button></div></div>
            <div class="campo-completo">
                <button class="boton" type="submit"><i class="fa-solid fa-user-check" aria-hidden="true"></i> Crear cuenta</button>
                <p class="texto-final">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a> · <a href="{{ route('home') }}">Inicio</a></p>
            </div>
        </form>
        <noscript>
            @if ($errors->any())
                <div class="mensaje-error" role="alert">@foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
            @endif
        </noscript>
    </section>
</main>

<dialog class="eleven-auth-dialog" id="eleven-auth-dialog" aria-labelledby="auth-dialog-title" aria-describedby="auth-dialog-description">
    <div class="eleven-dialog-top">
        <div class="eleven-dialog-icon"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i></div>
        <button type="button" class="eleven-dialog-x" data-auth-dismiss aria-label="Cerrar aviso"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>
    <h2 id="auth-dialog-title">Revisemos tu registro</h2>
    <p id="auth-dialog-description">Encontramos algunos detalles por corregir:</p>
    <ul class="eleven-dialog-errors" id="auth-dialog-errors"></ul>
    <button type="button" class="eleven-dialog-action" data-auth-dismiss>Entendido, corregir datos</button>
</dialog>
@if ($errors->any())
    <script type="application/json" id="eleven-register-errors">@json($errors->toArray())</script>
@endif
<script src="{{ asset('java/eleven-password-toggle.js') }}" defer></script>
<script src="{{ asset('java/eleven-auth-feedback.js') }}" defer></script>
<script src="{{ asset('java/eleven-register-age.js') }}" defer></script>
</body>
</html>
