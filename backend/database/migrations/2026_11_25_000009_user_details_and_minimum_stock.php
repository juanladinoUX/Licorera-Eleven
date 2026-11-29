<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('usuario') || !Schema::hasTable('productos')) {
            throw new \RuntimeException('Importa primero el respaldo de la base proyecto con las tablas usuario y productos.');
        }
        // Guardar el documento como texto, para no perder ceros iniciales.
        // La cédula de extranjería puede tener una longitud distinta de diez caracteres.
        DB::statement('ALTER TABLE `usuario` MODIFY COLUMN `N_Documento` VARCHAR(20) NULL');
        foreach ([
            'Tipo_Documento' => fn (Blueprint $t) => $t->string('Tipo_Documento', 2)->nullable(),
            'Fecha_Nacimiento' => fn (Blueprint $t) => $t->date('Fecha_Nacimiento')->nullable(),
            'Telefono' => fn (Blueprint $t) => $t->string('Telefono', 20)->nullable(),
            'Ciudad' => fn (Blueprint $t) => $t->string('Ciudad', 80)->nullable(),
            'Pais_Residencia' => fn (Blueprint $t) => $t->string('Pais_Residencia', 80)->nullable(),
        ] as $column => $add) {
            if (!Schema::hasColumn('usuario', $column)) Schema::table('usuario', $add);
        }
        if (!Schema::hasColumn('productos', 'Stock_Minimo')) {
            Schema::table('productos', fn (Blueprint $t) => $t->unsignedInteger('Stock_Minimo')->default(5));
        }
        // No asignar fechas de nacimiento inventadas a los usuarios antiguos.
        // No sobrescribir un mínimo personalizado ni tocar precios, promociones o compras.
    }
    // Rollback no destructivo: preservar los datos adicionales registrados por usuarios.
    public function down(): void {}
};
