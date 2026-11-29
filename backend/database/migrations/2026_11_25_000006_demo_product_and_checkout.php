<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('productos') || !Schema::hasTable('compra')) {
            throw new \RuntimeException('Importa primero tu base proyecto.sql (tablas productos y compra).');
        }

        if (!Schema::hasColumn('productos', 'Es_Sin_Alcohol')) {
            Schema::table('productos', fn (Blueprint $table) =>
                $table->boolean('Es_Sin_Alcohol')->default(false));
        }
        if (!Schema::hasColumn('productos', 'Descuento_Porcentaje')) {
            Schema::table('productos', fn (Blueprint $table) =>
                $table->unsignedTinyInteger('Descuento_Porcentaje')->default(0));
        }
        if (!Schema::hasColumn('compra', 'Medio_Prueba')) {
            Schema::table('compra', fn (Blueprint $table) =>
                $table->string('Medio_Prueba', 32)->nullable());
        }
        if (!Schema::hasColumn('compra', 'Referencia_Prueba')) {
            Schema::table('compra', fn (Blueprint $table) =>
                $table->string('Referencia_Prueba', 24)->nullable());
        }

        // Inserción idempotente: no sobrescribe cambios que ya hizo un administrador.
        if (!DB::table('productos')->where('Nombre_Product', 'Soda de Limon Eleven 0.0')->exists()) {
            DB::table('productos')->insert([
                'Nombre_Product' => 'Soda de Limon Eleven 0.0',
                'Valor_Product' => '12000.00',
                'Foto_Product' => 'catalogo-placeholder.svg',
                'Stock_Product' => 60,
                'Descripcion_Product' => 'Refresco de limón sin alcohol, fresco y cítrico.',
                'Estado_Product' => 1,
                'Es_Sin_Alcohol' => 1,
                'Descuento_Porcentaje' => 25,
            ]);
        }
    }

    // El rollback no elimina productos: podrían existir detalles de compras relacionados.
    public function down(): void {}
};
