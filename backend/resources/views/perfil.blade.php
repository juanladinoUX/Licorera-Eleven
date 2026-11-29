<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Mi perfil | Eleven</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="icon" href="{{ asset('imgs/eleven-emblema.png') }}" type="image/png"><link rel="stylesheet" href="{{ asset('css/estilos.iniciosesion.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-premium.css') }}"><link rel="stylesheet" href="{{ asset('css/laravel-eleven.css') }}"><link rel="stylesheet" href="{{ asset('css/eleven-fixes.css') }}"></head>
<body><main class="pagina-formulario"><section class="tarjeta formulario-tarjeta profile-card"><a class="auth-logo-link" href="{{ route('home') }}" aria-label="Volver al inicio"><img src="{{ asset('imgs/eleven-emblema.png') }}" class="auth-logo" alt="Logo Eleven"></a><p class="profile-eyebrow"><i class="fa-solid fa-user-shield"></i> MI CUENTA ELEVEN</p>
<h1>Mi perfil</h1><p class="subtitulo">Hola, {{ auth()->user()->Nombre }}. Información cargada desde la tabla <code>usuario</code>.</p><div class="linea-dorada"></div>
@if(session('success'))<p class="mensaje-exito" role="status">{{ session('success') }}</p>@endif
@if($errors->any())<div class="mensaje-error" role="alert">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
<form method="POST" action="{{ route('profile.update') }}" class="form-grid">@csrf @method('PUT')
<div class="grupo-formulario"><label for="Nombre">Nombre</label><input id="Nombre" name="Nombre" required minlength="3" maxlength="20" value="{{ old('Nombre',auth()->user()->Nombre) }}"></div>
<div class="grupo-formulario"><label for="Apellido">Apellido</label><input id="Apellido" name="Apellido" required minlength="3" maxlength="20" value="{{ old('Apellido',auth()->user()->Apellido) }}"></div>
<div class="grupo-formulario"><label for="Correo">Correo (solo lectura)</label><input id="Correo" type="email" value="{{ auth()->user()->Correo }}" readonly></div>
<div class="grupo-formulario"><label for="N_Documento">Documento (solo lectura)</label><input id="N_Documento" value="{{ auth()->user()->N_Documento }}" readonly></div>
<div class="grupo-formulario"><label for="Fecha_Nacimiento">Fecha de nacimiento (solo lectura)</label><input id="Fecha_Nacimiento" value="{{ auth()->user()->Fecha_Nacimiento?->format('d/m/Y') ?? 'No registrada' }}" readonly></div>
<div class="grupo-formulario"><label for="edad">Edad calculada (solo lectura)</label><input id="edad" value="{{ auth()->user()->edad ?? 'Sin registrar' }}" readonly></div>
<div class="grupo-formulario"><label for="Telefono">Teléfono</label><input id="Telefono" name="Telefono" maxlength="20" type="tel" value="{{ old('Telefono',auth()->user()->Telefono) }}"></div>
<div class="grupo-formulario"><label for="Ciudad">Ciudad</label><input id="Ciudad" name="Ciudad" maxlength="80" value="{{ old('Ciudad',auth()->user()->Ciudad) }}"></div>
<div class="grupo-formulario"><label for="Pais_Residencia">País de residencia</label><input id="Pais_Residencia" name="Pais_Residencia" maxlength="80" value="{{ old('Pais_Residencia',auth()->user()->Pais_Residencia) }}"></div>
<div class="grupo-formulario campo-completo"><label for="Direccion">Dirección</label><input id="Direccion" name="Direccion" required minlength="5" maxlength="50" value="{{ old('Direccion',auth()->user()->Direccion) }}"></div>
<div class="campo-completo profile-password-heading"><h2>Cambiar contraseña (opcional)</h2><p>Para cambiarla, completa los tres campos siguientes.</p></div>
<div class="grupo-formulario"><label for="current_password">Contraseña actual</label><input id="current_password" type="password" name="current_password" autocomplete="current-password"></div>
<div class="grupo-formulario"><label for="password">Nueva contraseña</label><input id="password" type="password" name="password" autocomplete="new-password"></div>
<div class="grupo-formulario"><label for="password_confirmation">Confirmar nueva contraseña</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"></div>
<div class="campo-completo"><button class="boton" type="submit">Guardar cambios</button></div>
</form><form method="POST" action="{{ route('logout') }}" style="margin-top:20px">@csrf<button type="submit" class="boton">Cerrar sesión</button></form>
<p class="texto-final"><a href="{{ route('home') }}">Volver a la página principal</a> @if(auth()->user()->Rol_User === 'Cliente' && auth()->user()->estado) · <a href="{{ route('orders.index') }}">Mis compras</a> @endif @can('manage-store') · <a href="{{ route('admin.dashboard') }}">Administración</a> @endcan</p>
</section></main></body></html>
