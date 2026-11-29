
<?php
    $eleven_pct = $product->discountPercent();
    $eleven_list = $product->effectivePriceCop();
    $eleven_final = $product->finalPriceCop();
?>
<?php if($eleven_pct > 0): ?>
    <?php if (! $__env->hasRenderedOnce('4f834bfc-06d5-4655-942b-32ec3297e317')): $__env->markAsRenderedOnce('4f834bfc-06d5-4655-942b-32ec3297e317'); ?>
        <?php echo $__env->make('partials.discount-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
    <div class="eleven-disc-price">
        <span class="eleven-disc-meta"><span class="eleven-disc-badge">−<?php echo e($eleven_pct); ?>%</span><s class="eleven-disc-old">$<?php echo e(number_format($eleven_list, 0, ',', '.')); ?></s></span>
        <span class="product-price">$<?php echo e(number_format($eleven_final, 0, ',', '.')); ?> COP</span>
        <small class="eleven-disc-promo"><?php echo e($product->Nombre_Promocion ?: 'Precio especial'); ?><?php if($product->Descuento_Fin): ?> · válido hasta el <?php echo e($product->Descuento_Fin->format('d/m/Y')); ?><?php endif; ?></small>
    </div>
<?php else: ?>
    <span class="product-price">$<?php echo e(number_format($eleven_list, 0, ',', '.')); ?> COP</span>
<?php endif; ?>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/partials/product-price.blade.php ENDPATH**/ ?>