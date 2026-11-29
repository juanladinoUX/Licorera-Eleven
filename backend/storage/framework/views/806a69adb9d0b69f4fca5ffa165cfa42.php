
<?php
    $eleven_deals = \App\Models\Product::activeDeals();
    $eleven_n = $eleven_deals->count();
?>
<?php if($eleven_n > 0 && !($onlyOffers ?? false)): ?>
    <?php if (! $__env->hasRenderedOnce('fb4a5f8f-63a4-4ee7-ab28-51a4d68c9bf1')): $__env->markAsRenderedOnce('fb4a5f8f-63a4-4ee7-ab28-51a4d68c9bf1'); ?>
        <?php echo $__env->make('partials.promo-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
    <a class="eleven-promo-banner" href="<?php echo e(route('products.index', ['oferta' => 1])); ?>">
        <strong>🔥 <?php echo e($eleven_n); ?> <?php echo e($eleven_n === 1 ? 'producto en oferta' : 'productos en oferta'); ?></strong>
        <span>Hasta −<?php echo e($eleven_deals->first()->discountPercent()); ?>% · Ver ofertas →</span>
    </a>
<?php endif; ?>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/partials/promo-banner.blade.php ENDPATH**/ ?>