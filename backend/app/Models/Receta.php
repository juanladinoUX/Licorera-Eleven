<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Receta extends Model {
    protected $table = 'recetas';
    protected $primaryKey = 'ID_Receta';
    public $timestamps = true;
    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';
    protected $fillable = ['Nombre_Receta','Descripcion_Receta','Ingredientes','Preparacion','Foto_Receta','Categoria_Receta','Tiempo_Minutos','Estado_Receta'];
    protected $casts = ['Estado_Receta'=>'boolean','Tiempo_Minutos'=>'integer'];
    public function imageUrl(): string {
       $filename = basename(str_replace('\\','/', (string)$this->Foto_Receta));
       return $filename && is_file(public_path('imgs/cocteles/'.$filename)) ? asset('imgs/cocteles/'.$filename) : asset('imgs/eleven-emblema.png');
    }
}
