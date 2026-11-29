<?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->Rol_User === 'Cliente' && (bool) auth()->user()->estado): ?>
        <button type="button"
                class="eleven-save-trigger"
                data-eleven-save
                data-item-id="<?php echo e((int) $product->ID_Product); ?>"
                data-item-name="<?php echo e($product->Nombre_Product); ?>"
                data-item-image="<?php echo e($product->imageUrl()); ?>"
                aria-label="Guardar <?php echo e($product->Nombre_Product); ?> en mi lista"
                aria-pressed="false"
                title="Guardar en mi lista de productos">
            <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
        </button>
    <?php endif; ?>
<?php else: ?>
    <a class="eleven-save-trigger" href="<?php echo e(route('login')); ?>"
       aria-label="Iniciar sesión para guardar <?php echo e($product->Nombre_Product); ?>"
       title="Inicia sesión para guardar en tu lista">
        <i class="fa-solid fa-cart-plus" aria-hidden="true"></i>
    </a>
<?php endif; ?>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/partials/catalog-save-button.blade.php ENDPATH**/ ?>