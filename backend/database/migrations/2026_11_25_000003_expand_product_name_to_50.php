<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // La columna anterior era VARCHAR(30); se conservan todas las filas existentes.
        Schema::table('productos', function (Blueprint $table) {
            $table->string('Nombre_Product', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Impedir una reversión con riesgo de perder nombres de más de 30 caracteres.
        if (DB::table('productos')->whereRaw('CHAR_LENGTH(Nombre_Product) > 30')->exists()) {
            throw new \RuntimeException('Hay nombres de más de 30 caracteres; no se puede revertir sin pérdida de datos.');
        }
        Schema::table('productos', function (Blueprint $table) {
            $table->string('Nombre_Product', 30)->nullable()->change();
        });
    }
};
