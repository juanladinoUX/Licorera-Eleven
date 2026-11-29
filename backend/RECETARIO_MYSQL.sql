-- Alternativa a artisan migrate: crea solo recetas, sin tocar las tablas originales.
CREATE TABLE IF NOT EXISTS `recetas` (
 `ID_Receta` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
 `Nombre_Receta` VARCHAR(100) NOT NULL UNIQUE,
 `Descripcion_Receta` VARCHAR(500) NULL,
 `Ingredientes` TEXT NOT NULL,
 `Preparacion` TEXT NOT NULL,
 `Foto_Receta` VARCHAR(150) NULL,
 `Categoria_Receta` VARCHAR(70) NOT NULL DEFAULT 'Sin alcohol',
 `Tiempo_Minutos` SMALLINT UNSIGNED NOT NULL DEFAULT 5,
 `Estado_Receta` TINYINT(1) NOT NULL DEFAULT 1,
 `creado_en` TIMESTAMP NULL,
 `actualizado_en` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Para llenar fichas desde Laravel: php artisan db:seed --class=RecetasSeeder
