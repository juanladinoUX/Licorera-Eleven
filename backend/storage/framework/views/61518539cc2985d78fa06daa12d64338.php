<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Licoreria Eleven</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&display=swap"
        rel="stylesheet">
    <link rel='stylesheet' href="<?php echo e(asset('css/estilos.css')); ?>">
    <link rel="icon" type="image/png" href="<?php echo e(asset('imgs/Eleven1.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/eleven-premium.css')); ?>">
    <link rel='stylesheet' href="<?php echo e(asset('css/eleven-fixes.css')); ?>">
    <link rel='stylesheet' href="<?php echo e(asset('css/eleven-info.css')); ?>">
    <link rel='stylesheet' href="<?php echo e(asset('css/eleven-list.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-catalog-display.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-promo.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/eleven-transition.css')); ?>">
</head>

<body>

    <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-subtitle">
                    <i class="fa-solid fa-martini-glass-citrus"></i>
                    Licorera premium · Eleven
                </div>
                <h1 class="hero-title">descubre nuestra selección <br><span>para cada ocasión</span></h1>
                <p class="hero-text">Explora bebidas seleccionadas, productos premium y ahora también nuestro recetario de cócteles clásicos con ingredientes y preparación paso a paso.</p>
                <div class="hero-buttons">
                    <a href="#products" class="btn btn-primary">ver productos</a>
                    <a href="<?php echo e(route('recipes.index')); ?>" class="btn btn-secondary">ver recetario</a>
                </div>
            </div>
            <img src="<?php echo e(asset('imgs/stella.jpg')); ?>" alt="Selección de bebidas de Eleven" class="hero-image">
        </div>
    </section>

    <section class="trust-ribbon" aria-label="Nuestra experiencia">
        <div class="container trust-ribbon-grid">
            <div><i class="fa-solid fa-award"></i><span><strong>Selección cuidada</strong><small>Marcas para cada ocasión</small></span></div>
            <div><i class="fa-solid fa-wine-bottle"></i><span><strong>Catálogo variado</strong><small>Cervezas, rones, whisky y más</small></span></div>
            <div><i class="fa-solid fa-martini-glass-citrus"></i><span><strong>Espíritu Eleven</strong><small>Ideas para brindar con estilo</small></span></div>
        </div>
    </section>

    <section class="category-explorer" aria-labelledby="category-title">
        <div class="container">
            <div class="category-heading"><p class="section-subtitle">explora la selección</p><h2 id="category-title" class="section-title">Encuentra tu próximo brindis</h2><p class="section-desc">Una selección para disfrutar con responsabilidad, desde cervezas especiales hasta destilados clásicos.</p></div>
            <div class="category-explorer-grid">
                <a href="<?php echo e(route('products.index', ['categoria'=>'Cerveza'])); ?>" class="category-tile"><span><i class="fa-solid fa-beer-mug-empty"></i></span><strong>Cervezas</strong><small>Locales e importadas</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Whisky'])); ?>" class="category-tile"><span><i class="fa-solid fa-whiskey-glass"></i></span><strong>Whisky</strong><small>Carácter y tradición</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Ron'])); ?>" class="category-tile"><span><i class="fa-solid fa-bottle-droplet"></i></span><strong>Ron</strong><small>Notas cálidas</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Vodka'])); ?>" class="category-tile"><span><i class="fa-solid fa-martini-glass"></i></span><strong>Vodka</strong><small>Versátil y fresco</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Aguardiente'])); ?>" class="category-tile"><span><i class="fa-solid fa-bottle-water"></i></span><strong>Aguardiente</strong><small>Sabor colombiano</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Vino'])); ?>" class="category-tile"><span><i class="fa-solid fa-wine-glass"></i></span><strong>Vinos</strong><small>Para compartir</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Tequila'])); ?>" class="category-tile"><span><i class="fa-solid fa-wine-bottle"></i></span><strong>Tequilas</strong><small>Tradición mexicana</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Gin'])); ?>" class="category-tile"><span><i class="fa-solid fa-martini-glass"></i></span><strong>Ginebras</strong><small>Para gin tonic</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Espumante'])); ?>" class="category-tile"><span><i class="fa-solid fa-champagne-glasses"></i></span><strong>Espumantes</strong><small>Brindis especiales</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Mezcladores'])); ?>" class="category-tile"><span><i class="fa-solid fa-glass-water"></i></span><strong>Mezcladores</strong><small>Completa tu bebida</small></a>
                <a href="<?php echo e(route('products.index', ['categoria'=>'Snacks'])); ?>" class="category-tile"><span><i class="fa-solid fa-cookie-bite"></i></span><strong>Snacks</strong><small>Para acompañar</small></a>
            </div>
        </div>
    </section>

    <section class="products" id="products">
        <div class="container">
            <div class="section-header">
                <div class="section-subtitle">nuestra selección</div>
                <h2 class="section-title">productos destacados</h2>
                <p class="section-desc">Una selección pensada para acompañar tus mejores momentos en Eleven.</p>
            </div>

            <?php echo $__env->make('partials.promo-banner', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if (! ($databaseReady)): ?>
                <p class="eleven-alert" role="status">No es posible cargar los productos en este momento. Revisa la conexión a MySQL.</p>
            <?php endif; ?>
            <div class="product-grid" id="home-product-grid">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="product-card">
                        <div class="product-img"><img src="<?php echo e($product->imageUrl()); ?>" alt="<?php echo e($product->Nombre_Product); ?>"><?php echo $__env->make('partials.catalog-save-button', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                        <div class="product-info">
                            <span class="product-tag"><?php echo e($product->category); ?></span>
                            <h3 class="product-title"><?php echo e($product->Nombre_Product); ?></h3>
                            <p class="product-desc"><?php echo e($product->Descripcion_Product); ?></p>
                            <div class="product-footer"><?php echo $__env->make('partials.product-price', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <article class="product-card"><div class="product-img"><img src="<?php echo e(asset('imgs/stella.jpg')); ?>" alt="Vista del catálogo Eleven"></div><div class="product-info"><span class="product-tag">Colección Eleven</span><h3 class="product-title">Catálogo Eleven</h3><p class="product-desc">Conecta MySQL para consultar el inventario real.</p></div></article>
                    <article class="product-card"><div class="product-img"><img src="<?php echo e(asset('imgs/cerveza alemana.jpeg')); ?>" alt="Vista del catálogo"></div><div class="product-info"><span class="product-tag">Colección Eleven</span><h3 class="product-title">Diseño original</h3><p class="product-desc">Conservamos los estilos CSS que ya tenías.</p></div></article>
                    <article class="product-card"><div class="product-img"><img src="<?php echo e(asset('imgs/Eleven1.png')); ?>" alt="Ejemplo de imagen Eleven"></div><div class="product-info"><span class="product-tag">Colección Eleven</span><h3 class="product-title">Laravel y MySQL</h3><p class="product-desc">Explora los productos disponibles y guárdalos en tu lista.</p></div></article>
                <?php endif; ?>
            </div>
        </div>
    </section>


    <section class="delivery-section" id="domicilios" aria-labelledby="delivery-title">
        <div class="container delivery-layout">
            <div class="delivery-copy">
                <p class="section-subtitle">ELEVEN A TU PUERTA</p>
                <h2 class="section-title" id="delivery-title">Domicilios pensados para ti</h2>
                <p class="section-desc">Consulta las opciones de entrega y disponibilidad para tu dirección.</p>
                <div class="delivery-benefits">
                    <div><span><i class="fa-solid fa-location-dot"></i></span><div><strong>Dirección completa</strong><small>Agrega dirección, barrio y localidad para orientar la entrega.</small></div></div>
                    <div><span><i class="fa-solid fa-credit-card"></i></span><div><strong>Opciones de pago</strong><small>El pago en línea estará disponible cuando se active una pasarela segura.</small></div></div>
                    <div><span><i class="fa-solid fa-user-shield"></i></span><div><strong>Entrega responsable</strong><small>La entrega de bebidas alcohólicas es únicamente para mayores de 18 años.</small></div></div>
                </div>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary"><i class="fa-solid fa-bottle-droplet"></i> Elegir productos</a>
            </div>
            <div class="delivery-feature-card">
                <div class="delivery-feature-icon"><i class="fa-solid fa-motorcycle"></i></div>
                <p class="delivery-kicker">SERVICIO DE DOMICILIO</p>
                <h3>Eleven a tu alcance.</h3>
                <p>La disponibilidad y el costo de envío se confirman según la dirección antes de coordinar el pedido.</p>
                <div class="delivery-note"><i class="fa-solid fa-circle-info"></i> La disponibilidad, el pago y la entrega requieren confirmación.</div>
            </div>
        </div>
    </section>

    <section class="location-section" id="ubicacion" aria-labelledby="location-title">
        <div class="container location-layout">
            <div class="location-map-card">
                <div class="location-map-glow"></div>
                <i class="fa-solid fa-map-location-dot location-map-icon"></i>
                <span class="location-map-label">ENCUENTRA ELEVEN</span>
                <h3>Explora la ubicación</h3>
                <p>Abre el mapa para buscar Licorera Eleven y revisar la ruta. La dirección exacta del local se puede configurar aquí cuando esté confirmada.</p>
                <a class="btn btn-primary" href="https://www.google.com/maps/search/?api=1&query=Licorera+Eleven" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-diamond-turn-right"></i> Abrir en Google Maps</a>
            </div>
            <div class="location-copy">
                <p class="section-subtitle">VISÍTANOS</p>
                <h2 class="section-title" id="location-title">Ubicación y cobertura</h2>
                <p class="section-desc">Queremos que encuentres Eleven con facilidad. Consulta el mapa y confirma la ubicación del punto físico antes de desplazarte.</p>
                <div class="location-detail"><span><i class="fa-solid fa-map-pin"></i></span><div><strong>Ubicación del local</strong><p>Busca “Licorera Eleven” en el mapa. Actualiza este bloque con la dirección exacta cuando la tengas definida.</p></div></div>
                <div class="location-detail"><span><i class="fa-solid fa-truck-fast"></i></span><div><strong>¿Prefieres domicilio?</strong><p>Ingresa tu barrio y localidad al finalizar la compra para revisar la cobertura disponible.</p></div></div>
                <a href="<?php echo e(route('home')); ?>#contactanos" class="location-contact-link">¿Necesitas ayuda? Contáctanos <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section class="contact-section" id="contactanos">
        <div class="container">
            <div class="section-header contact-header">
                <div class="section-subtitle">estamos para ayudarte</div>
                <h2 class="section-title">contáctanos</h2>
                <p class="section-desc">¿Tienes una pregunta sobre nuestros productos, pedidos o recetas? Déjanos tu mensaje y cuéntanos cómo podemos ayudarte.</p>
            </div>
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-card">
                        <span class="contact-icon"><i class="fa-solid fa-comments"></i></span>
                        <div><h3>Atención personalizada</h3><p>Recibe orientación para elegir productos y preparar tus cócteles favoritos.</p></div>
                    </div>
                    <div class="contact-card">
                        <span class="contact-icon"><i class="fa-solid fa-cart-shopping"></i></span>
                        <div><h3>Pedidos y productos</h3><p>Escríbenos tus dudas sobre disponibilidad, catálogo y pedidos.</p></div>
                    </div>
                    <div class="contact-card">
                        <span class="contact-icon"><i class="fa-solid fa-clock"></i></span>
                        <div><h3>Respondemos pronto</h3><p>Envíanos tu solicitud desde el formulario y te contactaremos cuando esté habilitado el servicio.</p></div>
                    </div>
                </div>
                <form class="contact-form" id="contactForm">
                    <div class="contact-form-row">
                        <div class="contact-field"><label for="contactName">Nombre</label><input id="contactName" type="text" placeholder="Tu nombre" required></div>
                        <div class="contact-field"><label for="contactEmail">Correo</label><input id="contactEmail" type="email" placeholder="tu@correo.com" required></div>
                    </div>
                    <div class="contact-field"><label for="contactMessage">Mensaje</label><textarea id="contactMessage" rows="5" placeholder="¿En qué podemos ayudarte?" required></textarea></div>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> enviar mensaje</button>
                    <p class="contact-success" id="contactSuccess" aria-live="polite"></p>
                </form>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>sobre eleven</h3>
                    <p style="color: var(--coffee-accent); margin-bottom:20px;">Una selección de bebidas para acompañar buenos momentos. En Eleven celebramos el sabor, la calidad y el consumo responsable.</p>
                    <div class="social-links">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>

                <div class="footer-column">
                    <h3>enlaces rápidos</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('products.index')); ?>">productos</a></li>
                        <li><a href="#">recetario</a></li>
                        <li><a href="<?php echo e(route('recipes.index')); ?>">recetario de cócteles</a></li>
                        <li><a href="<?php echo e(route('home')); ?>#contactanos">contáctanos</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h3>contáctanos</h3>
                    <ul class="footer-links">
                        <li><i class="fa-solid fa-location-dot"></i> Atención al cliente en Licorera Eleven</li>
                        <li><i class="fa-sharp fa-solid fa-phone"></i> Servicio y pedidos por canales digitales
                        </li>
                        <li><i class="fa-solid fa-envelope"></i> Contáctanos desde el formulario de esta página</li>
                        <li><i class="fa-solid fa-clock"></i></i>Horario sujeto a disponibilidad del establecimiento</li>
                    </ul>
                </div>
            </div>

            <div class="copyright">
                &copy; 2026 Licorera ELEVEN. Todos los derechos reservados. <span class="responsible-note">El exceso de alcohol es perjudicial para la salud. Prohibida la venta a menores de edad.</span>
            </div>
        </div>
    </footer>


























    
    <?php echo $__env->make('partials.saved-list', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <script src="<?php echo e(asset('java/catalog-list.js')); ?>" defer></script>
    <script src="<?php echo e(asset('java/script.js')); ?>"></script>
    
<?php echo $__env->make('partials.page-transition', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>

</html><?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/index.blade.php ENDPATH**/ ?>