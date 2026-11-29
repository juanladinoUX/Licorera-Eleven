    <header>
        <div class="container header-container">
           
            <a href="<?php echo e(route('home')); ?>" class="logo" aria-label="Licorera Eleven - Inicio">
                <img src="<?php echo e(asset('imgs/eleven-emblema.png')); ?>" alt="Emblema de Licorera Eleven" class="logo-mark">
                <span class="logo-text"><span>ELEVEN</span><small>DELI &amp; DRINKS</small></span>
            </a>

            
            <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menú">
                <i class="fa-solid fa-bars"></i>
            </button>

            
            <div class="nav-menu" id="nav-menu">
                <nav>
                    <ul>
                        <li><a href="<?php echo e(route('home')); ?>">inicio</a></li>
                        <?php $eleven_navDeals = \App\Models\Product::activeDeals()->count(); ?>
                        <li><a href="<?php echo e(route('products.index')); ?>">productos <?php if($eleven_navDeals > 0): ?><span class="eleven-promo-dot" title="<?php echo e($eleven_navDeals); ?> <?php echo e($eleven_navDeals === 1 ? 'producto en oferta' : 'productos en oferta'); ?>"><?php echo e($eleven_navDeals); ?></span><?php endif; ?></a></li>
                        <li><a href="<?php echo e(route('recipes.index')); ?>">recetario</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#ubicacion">ubicación</a></li><li><a href="<?php echo e(route('home')); ?>#domicilios">domicilios</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#contactanos">contactanos</a></li>
                    </ul>
                </nav>

                <div class="nav-buttons">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->Rol_User !== 'Admin'): ?><a href="<?php echo e(route('profile')); ?>" class="btn btn-secondary"><i class="fa-regular fa-user"></i> Mi perfil</a><?php endif; ?>
                        <?php if(auth()->user()->Rol_User === 'Cliente' && auth()->user()->estado): ?><a href="<?php echo e(route('orders.index')); ?>" class="btn btn-secondary"><i class="fa-solid fa-clock-rotate-left"></i> Mis compras</a><?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-store')): ?><a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-primary">Administración</a><?php endif; ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline"><?php echo csrf_field(); ?><button type="submit" class="btn btn-secondary">Cerrar sesión</button></form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-secondary"><i class="fa-regular fa-user"></i> Iniciar sesión</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Crear cuenta</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

<?php if(\App\Models\Product::activeDeals()->isNotEmpty()): ?><?php echo $__env->make('partials.promo-styles', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endif; ?>
<?php echo $__env->make('partials.promo-toast', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(session('profile_updated')): ?>
    <div class="eleven-profile-toast" id="eleven-profile-toast" role="status" aria-live="polite">
        <span class="eleven-profile-toast-icon" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
        <div><strong>¡Cambios guardados!</strong><p><?php echo e(session('profile_updated')); ?></p></div>
        <button type="button" aria-label="Cerrar notificación" onclick="this.closest('.eleven-profile-toast').remove()"><i class="fa-solid fa-xmark"></i></button>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/partials/navbar.blade.php ENDPATH**/ ?>