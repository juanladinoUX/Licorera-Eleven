<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $user->exists ? 'Editar usuario' : 'Nuevo usuario' }} | Eleven</title>
<link rel="icon" href="{{ asset('imgs/eleven-emblema.png') }}" type="image/png">
<link rel="stylesheet" href="{{ asset('css/eleven-dashboard.css') }}"></head>
<body class="eleven-panel">@include('admin.partials.topbar')
<main class="dash-form-shell"><div class="dash-heading"><div><span class="dash-eyebrow">Administración / usuarios</span><h1>{{ $user->exists ? 'Editar usuario #'.$user->ID_user : 'Crear usuario' }}</h1><p>Los cambios se guardan en la tabla real <code>usuario</code> de MySQL.</p></div></div>
<section class="dash-card edit-card">
@if($errors->any())<div role="alert" class="dash-alert error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="dash-form">@csrf @if($user->exists)@method('PUT')@endif
<label>Nombre<input name="Nombre" minlength="3" maxlength="20" required value="{{ old('Nombre',$user->Nombre) }}"></label>
<label>Apellido<input name="Apellido" minlength="3" maxlength="20" required value="{{ old('Apellido',$user->Apellido) }}"></label>
<label>Documento<input name="N_Documento" inputmode="numeric" minlength="10" maxlength="10" pattern="[0-9]{10}" required value="{{ old('N_Documento',$user->N_Documento) }}"></label>
<label>Correo electrónico<input name="Correo" type="email" maxlength="50" required value="{{ old('Correo',$user->Correo) }}"></label>
<label class="wide">Dirección<input name="Direccion" minlength="5" maxlength="50" required value="{{ old('Direccion',$user->Direccion) }}"></label>
<label>Rol<select name="Rol_User" required><option value="Cliente" @selected(old('Rol_User',$user->Rol_User ?? 'Cliente') === 'Cliente')>Cliente</option><option value="Admin" @selected(old('Rol_User',$user->Rol_User) === 'Admin')>Administrador</option></select></label>
<label>Estado<select name="estado" required><option value="1" @selected((string) old('estado',$user->exists ? (int)$user->estado : 1) === '1')>Activo</option><option value="0" @selected((string) old('estado',$user->exists ? (int)$user->estado : 1) === '0')>Inactivo</option></select></label>
<label>Contraseña @if($user->exists)<span class="field-hint">(dejar en blanco para conservar)</span>@endif<input name="password" type="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}></label>
<label>Confirmar contraseña<input name="password_confirmation" type="password" autocomplete="new-password" {{ $user->exists ? '' : 'required' }}></label>
<div class="wide dash-form-actions"><button class="dash-btn primary" type="submit">Guardar usuario</button><a class="dash-btn ghost" href="{{ route('admin.dashboard', ['panel'=>'usuarios']) }}">Cancelar</a></div>
</form></section></main></body></html>
