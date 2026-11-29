<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('compra_anulaciones')) return;

        // Si la versión 14 llegó a anular una compra, no podemos borrar esa
        // auditoría: una compra antigua reaparecería y los totales cambiarían.
        if (DB::table('compra_anulaciones')->exists()) {
            throw new \RuntimeException(
                'La tabla compra_anulaciones contiene registros. Haz copia de seguridad y revisa esas compras antes de eliminarla. No se ha borrado ningún dato.'
            );
        }
        Schema::dropIfExists('compra_anulaciones');
    }

    // Revertir NO debe recrear una estructura descartada por solicitud del proyecto.
    public function down(): void {}
};
