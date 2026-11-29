
<?php
    $eleven_deals = \App\Models\Product::activeDeals();
    $eleven_isAdmin = auth()->check() && auth()->user()->Rol_User === 'Admin';
?>
<?php if($eleven_deals->isNotEmpty() && !$eleven_isAdmin && !request()->routeIs('admin.*', 'orders.*')): ?>
    <?php if (! $__env->hasRenderedOnce('7ec784df-1d07-4de7-9354-067c417a65ca')): $__env->markAsRenderedOnce('7ec784df-1d07-4de7-9354-067c417a65ca'); ?>
        <?php echo $__env->make('partials.promo-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
    <div class="eleven-promo-toast" id="eleven-promo-toast" role="status" aria-live="polite" hidden>
        <button type="button" data-promo-close aria-label="Cerrar aviso">×</button>
        <h4>🔥 ¡Hay ofertas activas!</h4>
        <ul>
            <?php $__currentLoopData = $eleven_deals->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $deal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><span><?php echo e(\Illuminate\Support\Str::limit($deal->Nombre_Product, 32)); ?></span><b>−<?php echo e($deal->discountPercent()); ?>%</b></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <a class="eleven-promo-cta" href="<?php echo e(route('products.index', ['oferta' => 1])); ?>">Ver <?php echo e($eleven_deals->count() === 1 ? 'la oferta' : 'las '.$eleven_deals->count().' ofertas'); ?></a>
    </div>
    <script>
    (function () {
        var toast = document.getElementById('eleven-promo-toast');
        if (!toast) return;
        try { if (sessionStorage.getItem('eleven_promo_seen') === '1') return; } catch (e) {}
        toast.hidden = false;
        function close() {
            toast.hidden = true;
            try { sessionStorage.setItem('eleven_promo_seen', '1'); } catch (e) {}
        }
        toast.querySelector('[data-promo-close]').addEventListener('click', close);
        toast.querySelector('.eleven-promo-cta').addEventListener('click', close);
        setTimeout(close, 10000);
    })();
    </script>
<?php endif; ?>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/partials/promo-toast.blade.php ENDPATH**/ ?>