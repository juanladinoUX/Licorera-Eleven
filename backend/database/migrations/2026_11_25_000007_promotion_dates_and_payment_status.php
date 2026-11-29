<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('productos') || !Schema::hasTable('compra')) {
            throw new \RuntimeException('Faltan las tablas originales productos y compra. Revisa DB_DATABASE en .env.');
        }
        if (!Schema::hasColumn('productos', 'Descuento_Inicio')) {
            Schema::table('productos', fn (Blueprint $t) => $t->date('Descuento_Inicio')->nullable());
        }
        if (!Schema::hasColumn('productos', 'Descuento_Fin')) {
            Schema::table('productos', fn (Blueprint $t) => $t->date('Descuento_Fin')->nullable());
        }
        if (!Schema::hasColumn('productos', 'Nombre_Promocion')) {
            Schema::table('productos', fn (Blueprint $t) => $t->string('Nombre_Promocion', 70)->nullable());
        }
        if (!Schema::hasColumn('compra', 'Estado_Pago')) {
            // No asumimos que las compras anteriores estaban pagadas.
            Schema::table('compra', fn (Blueprint $t) => $t->string('Estado_Pago', 24)->nullable());
        }

        // Nombres comerciales para las columnas del pago. MariaDB 10.4 soporta
        // CHANGE COLUMN (el RENAME COLUMN de algunos servidores antiguos no).
        // Los registros históricos conservan íntegros sus valores.
        if (Schema::hasColumn('compra', 'Medio_Prueba') && !Schema::hasColumn('compra', 'Medio_Pago')) {
            DB::statement('ALTER TABLE `compra` CHANGE COLUMN `Medio_Prueba` `Medio_Pago` VARCHAR(32) NULL');
        }
        if (Schema::hasColumn('compra', 'Referencia_Prueba') && !Schema::hasColumn('compra', 'Referencia_Pedido')) {
            DB::statement('ALTER TABLE `compra` CHANGE COLUMN `Referencia_Prueba` `Referencia_Pedido` VARCHAR(24) NULL');
        }
        // Si ya existían columnas personalizadas, preservar la información antigua.
        if (Schema::hasColumn('compra', 'Medio_Prueba') && Schema::hasColumn('compra', 'Medio_Pago')) {
            DB::table('compra')->whereNull('Medio_Pago')->update(['Medio_Pago' => DB::raw('Medio_Prueba')]);
        }
        if (Schema::hasColumn('compra', 'Referencia_Prueba') && Schema::hasColumn('compra', 'Referencia_Pedido')) {
            DB::table('compra')->whereNull('Referencia_Pedido')->update(['Referencia_Pedido' => DB::raw('Referencia_Prueba')]);
        }
        if (!Schema::hasColumn('compra', 'Medio_Pago') || !Schema::hasColumn('compra', 'Referencia_Pedido')) {
            throw new \RuntimeException('No se encontraron las columnas de método y referencia. Ejecuta primero la migración 000006.');
        }

        // Descripciones heredadas: cambiar solo la frase exacta, sin sobrescribir
        // imágenes o ediciones del administrador.
        DB::table('productos')
            ->where('Nombre_Product', 'Soda de Limon Eleven 0.0')
            ->where('Descripcion_Product', 'Refresco de limon sin alcohol, para la demostracion de descuentos del SENA.')
            ->update(['Descripcion_Product' => 'Refresco de limón sin alcohol, fresco y cítrico.']);

        // Preservar las modificaciones del administrador y las compras existentes.
        // Campaña de Navidad para la bebida sin alcohol (01-31 diciembre 2026).
        DB::table('productos')
            ->where('Nombre_Product', 'Soda de Limon Eleven 0.0')
            ->where('Es_Sin_Alcohol', 1)
            ->where('Descuento_Porcentaje', 25)
            ->whereNull('Descuento_Inicio')
            ->whereNull('Descuento_Fin')
            ->update([
                'Nombre_Promocion' => 'Promoción de Navidad',
                'Descuento_Inicio' => '2026-12-01',
                'Descuento_Fin' => '2026-12-31',
            ]);
    }

    // Sin rollback destructivo: una compra o producto puede estar utilizando los campos.
    public function down(): void {}
};
