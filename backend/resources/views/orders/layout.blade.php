<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Eleven') · Eleven</title>
<link rel="icon" href="{{ asset('imgs/eleven-emblema.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-premium.css') }}">
<link rel="stylesheet" href="{{ asset('css/laravel-eleven.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-fixes.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-demo.css') }}">
<link rel="stylesheet" href="{{ asset('css/eleven-orders.css') }}">
</head>
<body class="ed-body">
@include('partials.navbar')
<main class="ed-shell ed-main">
<div class="ed-banner"><span class="ed-dot"></span><strong>PROYECTO ACADÉMICO · ENTORNO DE PRUEBAS</strong><span>Sin pagos bancarios, envíos ni entregas reales.</span></div>
@if($errors->any())<div class="ed-feedback error" role="alert"><strong>Revisa estos datos:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if(session('order_error'))<div class="ed-feedback error" role="alert">{{ session('order_error') }}</div>@endif
@yield('content')
</main>
<footer class="ed-footer"><div class="ed-shell">ELEVEN · Proyecto académico SENA · Comprobantes sin validez comercial ni fiscal</div></footer>
<script src="{{ asset('java/script.js') }}" defer></script>
</body></html>
