<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('productos')) {
            throw new \RuntimeException('No existe la tabla productos: comprueba DB_DATABASE=proyecto e importa primero el respaldo de MySQL.');
        }

        // La columna fue creada en la v15. No modificar ni borrar productos.
        if (Schema::hasColumn('productos', 'Es_Sin_Alcohol')) {
            Schema::table('productos', function (Blueprint $table): void {
                $table->dropColumn('Es_Sin_Alcohol');
            });
        }
    }

    // Revertir este cambio no debería reintroducir una clasificación obsoleta.
    public function down(): void {}
};
