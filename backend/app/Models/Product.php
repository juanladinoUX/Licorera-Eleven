<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Tabla real `productos`: sin timestamps ni columna category. */
class Product extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'ID_Product';
    public $timestamps = false;
    protected $fillable = [
        'Nombre_Product', 'Valor_Product', 'Foto_Product',
        'Stock_Product', 'Descripcion_Product', 'Estado_Product',
    ];
    protected $casts = ['Valor_Product' => 'decimal:2', 'Estado_Product' => 'boolean', 'Stock_Product' => 'integer'];

    public function scopeAvailable($query)
    {
        return $query->where('Estado_Product', 1)->where('Stock_Product', '>', 0);
    }

    public function getCategoryAttribute(): string
    {
        $name = Str::lower((string) $this->Nombre_Product);
        if (Str::contains($name, ['aguardiente'])) return 'Aguardiente';
        if (Str::contains($name, ['whisky', 'whiskey', 'johnnie'])) return 'Whisky';
        if (Str::contains($name, ['pilsen','paulaner','erdinger','beck', 'baltika','asahi','cusqueña','stella','cerveza'])) return 'Cerveza';
        return 'Otros';
    }

    public function imageUrl(): string
    {
        $image = trim((string) $this->Foto_Product);
        // No se aceptan URL externas ni rutas con traversal en este campo legado.
        $image = basename(str_replace('\\', '/', $image));
        if ($image !== '' && is_file(public_path('imgs/'.$image))) {
            return asset('imgs/'.$image);
        }
        // Reutiliza solo archivos locales que correspondan de forma inequívoca.
        // No se asignan fotos de marcas ajenas ni se inventan fotografías.
        if (Str::contains(Str::lower((string) $this->Nombre_Product), 'paulaner') && is_file(public_path('imgs/paulaner1.webp'))) {
            return asset('imgs/paulaner1.webp');
        }
        return asset('imgs/catalogo-placeholder.svg');
    }
}
