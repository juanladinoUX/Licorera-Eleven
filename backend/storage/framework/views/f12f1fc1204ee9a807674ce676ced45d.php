<?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->Rol_User === 'Cliente' && (bool) auth()->user()->estado): ?>
        
        <div class="eleven-list-root" data-eleven-list-root
             data-storage-user="<?php echo e((int) auth()->id()); ?>"
             data-placeholder="<?php echo e(asset('imgs/catalogo-placeholder.svg')); ?>"
             data-list-server-error="<?php echo e($errors->first('items') ?: session('order_error', '')); ?>">
            <div class="eleven-list-panel" id="eleven-list-panel" aria-labelledby="eleven-list-title" hidden>
                <div class="eleven-list-heading">
                    <div>
                        <span class="eleven-list-eyebrow">ELEVEN · CATÁLOGO</span>
                        <h2 id="eleven-list-title">Mi carrito <span aria-hidden="true">✦</span></h2>
                        <p>Artículos seleccionados</p>
                    </div>
                    <button type="button" class="eleven-list-close" data-list-close aria-label="Cerrar mi lista">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="eleven-list-scroll">
                    <div data-list-items class="eleven-list-items" aria-live="polite"></div>
                </div>
                <div class="eleven-list-bottom">
                    <div class="eleven-list-server-error" data-list-server-error role="alert" hidden></div>
                    <form action="<?php echo e(route('orders.prepare')); ?>" method="POST" data-list-demo-form class="eleven-demo-form">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="items" data-list-demo-items>
                        <button type="submit" class="eleven-demo-proceed" data-list-demo-submit><i class="fa-solid fa-arrow-right" aria-hidden="true"></i> Continuar al resumen</button>
                    </form>
                    <a href="<?php echo e(route('orders.index')); ?>" class="eleven-demo-history"><i class="fa-solid fa-receipt" aria-hidden="true"></i> Mis compras</a>
                    <button type="button" class="eleven-list-clear" data-list-clear>Vaciar lista</button>
                    <p>Los pedidos requieren confirmación. No introduzcas datos bancarios reales mientras el pago en línea no esté habilitado.</p>
                </div>
            </div>
            <button type="button" class="eleven-list-fab" data-list-toggle
                    aria-label="Abrir mi lista de productos guardados"
                    aria-controls="eleven-list-panel" aria-expanded="false"
                    title="Mi lista de productos">
                <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>
                <span class="eleven-list-count" data-list-count aria-label="0 productos guardados">0</span>
                <span class="eleven-list-fab-text">Mi lista</span>
            </button>
            <div class="eleven-list-toast" data-list-toast role="status" aria-live="polite" hidden></div>
        </div>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/partials/saved-list.blade.php ENDPATH**/ ?>