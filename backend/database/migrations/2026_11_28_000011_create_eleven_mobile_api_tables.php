<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('usuario')) {
            throw new RuntimeException('Importa primero la base MySQL proyecto; no uses migrate:fresh.');
        }
        if (!Schema::hasTable('eleven_api_tokens')) {
            Schema::create('eleven_api_tokens', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->index();
                $table->char('token_hash', 64)->unique();
                $table->string('device_name', 80)->default('Eleven móvil');
                $table->dateTime('expires_at')->index();
                $table->dateTime('last_used_at')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('eleven_observaciones')) {
            Schema::create('eleven_observaciones', function (Blueprint $table) {
                $table->id();
                $table->string('titulo', 100);
                $table->text('descripcion')->nullable();
                $table->string('estado', 24)->default('pendiente')->index();
                $table->unsignedBigInteger('creado_por')->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Evita eliminar registros internos y sesiones de la aplicación por accidente.
    }
};
