<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('recetas')) return;
        Schema::create('recetas', function(Blueprint $table) {
            $table->increments('ID_Receta');
            $table->string('Nombre_Receta', 100);
            $table->string('Descripcion_Receta', 500)->nullable();
            $table->text('Ingredientes');
            $table->text('Preparacion');
            $table->string('Foto_Receta', 150)->nullable();
            $table->string('Categoria_Receta', 70)->default('Sin alcohol');
            $table->unsignedSmallInteger('Tiempo_Minutos')->default(5);
            $table->boolean('Estado_Receta')->default(true);
            $table->timestamp('creado_en')->nullable();
            $table->timestamp('actualizado_en')->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('recetas'); }
};
