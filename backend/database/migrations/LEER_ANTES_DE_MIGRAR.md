# Esquema legado

Tu archivo original `proyecto.sql` ya contiene `usuario`, `productos`, `compra`, `product_compra`, `auditoria_correos`, vistas y triggers. En esta versión NO se crean tablas en migrations ni se reemplazan por `users`, `products` u `orders`. No necesitas ejecutar `php artisan migrate`.

Importa tu `proyecto.sql` con phpMyAdmin antes de usar las pantallas que consultan la BD. La importación del archivo original incluye DROP TABLE; nunca la ejecutes sobre una base con datos nuevos sin una copia de seguridad.


V9: NO se necesitan migraciones para compras: se usan las tablas originales `compra` y `product_compra`. La migración de `compra_demo` de v8 ya no está incluida.
