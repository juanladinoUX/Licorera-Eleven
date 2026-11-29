<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('productos') || !Schema::hasTable('compra')) {
            throw new \RuntimeException('Primero importa la base proyecto con productos y compra. No ejecutes migrate:fresh.');
        }
        // Una fecha por ficha de producto. No equivale a trazabilidad por lotes.
        if (!Schema::hasColumn('productos', 'Fecha_Vencimiento')) {
            Schema::table('productos', fn (Blueprint $t) => $t->date('Fecha_Vencimiento')->nullable());
        }
        if (!Schema::hasColumn('compra', 'Estado_Pedido')) {
            // NULL para registros anteriores: no se inventa un seguimiento histórico.
            Schema::table('compra', fn (Blueprint $t) => $t->string('Estado_Pedido', 32)->nullable());
        }
        if (!Schema::hasColumn('compra', 'Observacion_Pedido')) {
            Schema::table('compra', fn (Blueprint $t) => $t->string('Observacion_Pedido', 400)->nullable());
        }
        if (!Schema::hasColumn('compra', 'Estado_Pedido_Actualizado_En')) {
            Schema::table('compra', fn (Blueprint $t) => $t->dateTime('Estado_Pedido_Actualizado_En')->nullable());
        }
    }

    // Se conservan los datos operativos de las tablas originales.
    public function down(): void {}
};
