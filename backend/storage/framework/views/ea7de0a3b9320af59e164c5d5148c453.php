<?php $__env->startSection('title','Finalizar pedido'); ?>
<?php $__env->startSection('content'); ?>
<div class="ed-pagehead"><div><span class="ed-kicker">FINALIZAR PEDIDO</span><h1>Revisar y confirmar</h1><p>Consulta el resumen, elige un método de pago y registra tu pedido.</p></div><span class="ed-tag">Resumen y pago</span></div>
<div class="ed-columns">
<section class="ed-card">
  <div class="ed-card-title"><span>01</span><h2>Resumen del carrito</h2></div>
  <?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="ed-line"><img src="<?php echo e($line['product']->imageUrl()); ?>" alt=""><div><h3><?php echo e($line['product']->Nombre_Product); ?></h3>
      <small><?php echo e($line['quantity']); ?> <?php echo e($line['quantity'] === 1 ? 'unidad' : 'unidades'); ?> ×
        <?php if($line['discountPercent'] > 0): ?><s class="eleven-disc-old">$<?php echo e(number_format($line['originalPriceCents']/100,0,',','.')); ?></s> <span class="eleven-disc-new">$<?php echo e(number_format($line['priceCents']/100,0,',','.')); ?></span><?php else: ?> $<?php echo e(number_format($line['priceCents']/100,0,',','.')); ?><?php endif; ?></small>
      <?php if($line['discountPercent'] > 0): ?><small class="eo-discount-note"><?php echo e($line['product']->Nombre_Promocion ?: 'Descuento'); ?> · <?php echo e($line['discountPercent']); ?> % de descuento aplicado</small><?php endif; ?>
    </div><strong>$<?php echo e(number_format($line['subtotalCents']/100,0,',','.')); ?></strong></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php $savingsCents = collect($lines)->sum(fn ($l) => ($l['originalPriceCents'] - $l['priceCents']) * $l['quantity']); ?>
  <?php if($savingsCents > 0): ?>
    <?php echo $__env->make('partials.discount-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="eleven-disc-saving"><span>Ahorraste en este pedido</span><strong>$<?php echo e(number_format($savingsCents/100,0,',','.')); ?></strong></div>
  <?php endif; ?>
  <div class="ed-total"><span>Total del pedido (COP)</span><strong>$<?php echo e(number_format($totalCents/100,0,',','.')); ?></strong></div>
  <p class="ed-tip">El importe del pedido se calcula con los precios vigentes (incluidos los descuentos activos hoy) y las existencias disponibles.</p>
</section>
<section class="ed-card" data-eo-checkout>
  <div class="ed-card-title"><span>02</span><h2>Seleccionar método de pago</h2></div>
  <div class="ed-details"><div><span>Cliente</span><strong><?php echo e(auth()->user()->Nombre); ?> <?php echo e(auth()->user()->Apellido); ?></strong></div><div><span>Correo</span><strong><?php echo e(auth()->user()->Correo); ?></strong></div></div>
  <div class="eo-card-visual" aria-label="Vista previa de tarjeta">
    <span class="eo-card-top"><span class="eo-card-label">ELEVEN · CHECKOUT</span><button type="button" class="eo-card-reveal" id="eo-card-reveal" aria-pressed="false" aria-controls="eo-card-number-preview">Mostrar número</button></span>
    <span class="eo-card-chip">▦</span>
    <strong id="eo-card-number-preview" data-eo-card-preview aria-live="off">•••• •••• •••• ••••</strong>
    <span class="eo-card-foot"><span data-eo-card-name>DATOS DE TARJETA</span><span data-eo-card-expiry>MM/AA</span></span>
  </div>
  <form method="POST" action="<?php echo e(route('orders.confirm')); ?>" id="ed-confirm-form" autocomplete="off" novalidate>
    <?php echo csrf_field(); ?>
    <input type="hidden" name="nonce" value="<?php echo e(session('eleven_order_nonce')); ?>">
    <input type="hidden" name="formato_validado" value="" id="eo-form-validation">
    <fieldset class="eo-fieldset"><legend class="ed-label">Método de pago</legend>
      <label class="ed-option"><input type="radio" name="medio_pago" value="tarjeta" <?php if(old('medio_pago', 'tarjeta') === 'tarjeta'): echo 'checked'; endif; ?>><span class="ed-option-icon">▣</span><span><strong>Tarjeta de crédito / débito</strong><small>Crédito o débito</small></span></label>
      <label class="ed-option"><input type="radio" name="medio_pago" value="transferencia" <?php if(old('medio_pago') === 'transferencia'): echo 'checked'; endif; ?>><span class="ed-option-icon">⇄</span><span><strong>Nequi / transferencia</strong><small>Pago mediante transferencia</small></span></label>
      <label class="ed-option"><input type="radio" name="medio_pago" value="efectivo" <?php if(old('medio_pago') === 'efectivo'): echo 'checked'; endif; ?>><span class="ed-option-icon">＄</span><span><strong>Efectivo</strong><small>Pago contra entrega</small></span></label>
    </fieldset>

    <div class="eo-payment-panel" data-eo-method="tarjeta">
      <div class="eo-panel-title"><strong>Datos de tarjeta</strong></div>
      <label class="eo-field">Nombre del titular<input type="text" id="eo-card-holder" maxlength="70" placeholder="Nombre Apellido" autocomplete="off" data-eo-sensitive></label>
      <label class="eo-field">Número de tarjeta<input type="text" id="eo-card-number" inputmode="numeric" maxlength="23" placeholder="0000 0000 0000 0000" autocomplete="off" data-eo-sensitive></label>
      <div class="eo-field-row">
        <label class="eo-field">Fecha de vencimiento<input type="text" id="eo-expiry" inputmode="numeric" maxlength="5" placeholder="MM/AA" autocomplete="off" data-eo-sensitive></label>
        <label class="eo-field">Código de seguridad<input type="password" id="eo-cvv" inputmode="numeric" maxlength="4" placeholder="CVV" autocomplete="off" data-eo-sensitive></label>
      </div>
    </div>
    <div class="eo-payment-panel" data-eo-method="transferencia" hidden>
      <div class="eo-panel-title"><strong>Nequi / transferencia bancaria</strong></div>
      <label class="eo-field">Número móvil <input type="text" id="eo-phone" inputmode="numeric" maxlength="10" placeholder="3000000000" autocomplete="off" data-eo-sensitive></label>
      <label class="eo-field">Referencia de transferencia<input type="text" id="eo-transfer-reference" maxlength="20" placeholder="Referencia del movimiento" autocomplete="off"></label>
      <p class="eo-data-warning">Nunca compartas contraseñas ni códigos de acceso a Nequi. La transferencia deberá verificarse con el proveedor.</p>
    </div>
    <div class="eo-payment-panel" data-eo-method="efectivo" hidden>
      <p class="eo-cash-info">El pago en efectivo se verificará al recibir el importe correspondiente.</p>
    </div>
    <p id="eo-checkout-validation-message" class="eo-feedback" role="alert" aria-live="polite" hidden></p>
    <label class="ed-consent"><input type="checkbox" name="confirmacion_pedido" value="1" id="eo-confirm" required><span>Confirmo que he revisado mi pedido y que soy mayor de edad</span></label>
    <p class="eo-payment-notice">Los pagos en línea aún no están habilitados. Tu pedido quedará pendiente de confirmación; no introduzcas datos bancarios reales.</p>
    <button type="submit" class="ed-button ed-button-gold" id="ed-submit">Registrar pedido<span>→</span></button>
    <a class="ed-back" href="<?php echo e(route('products.index')); ?>">← Volver al catálogo</a>
  </form>
</section>
</div>
<script src="<?php echo e(asset('java/eleven-payment.js')); ?>" defer></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('orders.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/orders/checkout.blade.php ENDPATH**/ ?>