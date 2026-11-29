<?php $__env->startSection('title','Mis compras'); ?>
<?php $__env->startSection('content'); ?>
<div class="ed-pagehead"><div><span class="ed-kicker">MI CUENTA ELEVEN</span><h1>Mis compras</h1><p>Consulta la preparación de tus pedidos para retiro en tienda. No contamos con domicilios por ahora.</p></div><a class="ed-button ed-button-gold" href="<?php echo e(route('products.index')); ?>">Volver al catálogo +</a></div>
<section class="ed-card ed-wide"><div class="ed-card-title"><span>▤</span><h2>Historial de la cuenta</h2></div>
<?php if($orders->count()): ?>
<div class="ed-tablewrap"><table class="ed-table"><thead><tr><th>N.º compra</th><th>Fecha</th><th>Estado del pedido</th><th>Estado del pago</th><th>Líneas registradas</th><th>Total COP</th><th>Detalle</th></tr></thead><tbody>
<?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><strong>#<?php echo e($order->ID_Compra); ?></strong></td><td><?php echo e($order->Fecha_Compra?->format('d/m/Y') ?? '—'); ?></td><td><span class="v20-order-label"><?php echo e($order->order_status_label); ?></span></td><td><?php echo e($order->payment_status_label); ?></td><td><?php echo e($order->items_count); ?></td><td>$<?php echo e(number_format((float)$order->Total_Compra,0,',','.')); ?></td><td><a class="ed-pill" href="<?php echo e(route('orders.show', $order)); ?>">Ver detalle →</a></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table></div>
<?php else: ?>
<div class="ed-empty"><span>◇</span><h3>No tienes registros todavía</h3><p>Selecciona artículos, ajusta las cantidades y continúa con tu pedido.</p><a class="ed-button ed-button-gold" href="<?php echo e(route('products.index')); ?>">Explorar catálogo</a></div>
<?php endif; ?></section>
<p class="eo-disclaimer">Los estados de preparación son independientes del pago. Los pedidos anteriores a esta actualización pueden aparecer como «Sin seguimiento».</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('orders.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\juand\Downloads\Eleven_v20_4_Ojito_Contrasenas\LicoreraElevenLaravel\resources\views/orders/index.blade.php ENDPATH**/ ?>