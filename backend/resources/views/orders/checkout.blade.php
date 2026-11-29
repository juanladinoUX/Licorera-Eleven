@extends('orders.layout')
@section('title','Finalizar compra de prueba')
@section('content')
<div class="ed-pagehead"><div><span class="ed-kicker">PASO 1 DE 2 · RESUMEN</span><h1>Finalizar compra</h1><p>Comprueba cantidades e importes del ejercicio antes de confirmar.</p></div><span class="ed-tag">Modo académico</span></div>
<div class="ed-columns">
<section class="ed-card"><div class="ed-card-title"><span>01</span><h2>Resumen de tu carrito</h2></div>
@foreach($lines as $line)
<div class="ed-line"><img src="{{ $line['product']->imageUrl() }}" alt=""><div><h3>{{ $line['product']->Nombre_Product }}</h3><small>{{ $line['quantity'] }} {{ $line['quantity'] === 1 ? 'unidad' : 'unidades' }} × ${{ number_format($line['priceCents']/100,0,',','.') }}</small></div><strong>${{ number_format($line['subtotalCents']/100,0,',','.') }}</strong></div>
@endforeach
<div class="ed-total"><span>Total de la práctica (COP)</span><strong>${{ number_format($totalCents/100,0,',','.') }}</strong></div>
<p class="ed-tip">Los importes se calculan desde la base de datos. Al confirmar, las tablas originales <code>compra</code> y <code>product_compra</code> registrarán el ejercicio. El trigger existente actualizará el inventario de práctica.</p>
</section>
<section class="ed-card"><div class="ed-card-title"><span>02</span><h2>Confirmación de prueba</h2></div>
<div class="ed-details"><div><span>Cliente</span><strong>{{ auth()->user()->Nombre }} {{ auth()->user()->Apellido }}</strong></div><div><span>Correo</span><strong>{{ auth()->user()->Correo }}</strong></div></div>
<div class="eo-card-visual" aria-label="Diseño ilustrativo de tarjeta, no admite datos financieros">
<span class="eo-card-label">ELEVEN • TARJETA DE PRUEBA</span><span class="eo-card-chip">▦</span>
<strong>•••• &nbsp; •••• &nbsp; •••• &nbsp; 4242</strong>
<span class="eo-card-foot"><span>INTERFAZ ILUSTRATIVA</span><span>NO USAR TARJETAS REALES</span></span>
</div>
<form method="POST" action="{{ route('orders.confirm') }}" id="ed-confirm-form">
@csrf
<input type="hidden" name="nonce" value="{{ session('eleven_order_nonce') }}">
<fieldset class="eo-fieldset"><legend class="ed-label">Forma de pago representada</legend>
<label class="ed-option"><input type="radio" name="medio_prueba" value="tarjeta_prueba" {{ old('medio_prueba','tarjeta_prueba') === 'tarjeta_prueba' ? 'checked' : '' }}><span class="ed-option-icon">▣</span><span><strong>Tarjeta ficticia</strong><small>Solo representación visual; no se captura número ni CVV</small></span></label>
<label class="ed-option"><input type="radio" name="medio_prueba" value="transferencia_prueba" {{ old('medio_prueba') === 'transferencia_prueba' ? 'checked' : '' }}><span class="ed-option-icon">⇄</span><span><strong>Transferencia ficticia</strong><small>Sin bancos, pasarela o pagos reales</small></span></label>
</fieldset>
<label class="ed-consent"><input type="checkbox" name="confirmacion_academica" value="1" required><span>Confirmo que estoy registrando una <strong>operación académica</strong> en la base de datos y que no existe ningún pago ni entrega real.</span></label>
<button type="submit" class="ed-button ed-button-gold" id="ed-submit">Confirmar registro <span>→</span></button>
<a class="ed-back" href="{{ route('products.index') }}">← Volver al catálogo</a>
</form>
</section>
</div>
<script>document.getElementById('ed-confirm-form').addEventListener('submit',function(){const b=document.getElementById('ed-submit');b.disabled=true;b.textContent='Registrando en MySQL…';});</script>
@endsection
