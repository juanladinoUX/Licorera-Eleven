# Base existente: `proyecto` (MariaDB/MySQL)

No se vuelve a importar `proyecto.sql` en una base con datos. Las tablas
legadas `usuario`, `productos`, `compra` y `product_compra` ya existen.

**V15:** ejecuta `php artisan migrate` una vez desde la carpeta del proyecto
con MySQL/XAMPP iniciado y `.env` configurado. Las migraciones
pendientes agregan columnas a `productos` y `compra`, y una bebida sin alcohol
con descuento. NO crean una tabla nueva de ventas ni de anulaciones.

La migración `2026_11_25_000005_remove_compra_anulaciones` elimina la tabla
de anulaciones de la versión anterior **solo si está vacía**; si contiene
registros, aborta para que revises primero esos datos. La migración antigua
que la creaba ya no forma parte de este paquete.

No uses `php artisan migrate:fresh` ni `php artisan db:wipe`: destruirían
las tablas existentes.

## V16

La migración `2026_11_25_000007_promotion_dates_and_payment_status.php` agrega las fechas y nombre de promoción, el estado del pago y actualiza los nombres de las columnas de medio y referencia. No elimina compras ni detalles. Revisa `CAMBIOS_V16.md` antes de ejecutar `php artisan migrate`.

## V18

`2026_11_25_000008_remove_alcohol_flag_from_products.php` elimina la columna `Es_Sin_Alcohol` **después** de las migraciones anteriores, conservando todos los registros. Los porcentajes y las fechas de promociones pasan a ser editables para cualquier producto en la administración. Los precios con descuento solo se previsualizan en la administración y no se aplican al checkout.
