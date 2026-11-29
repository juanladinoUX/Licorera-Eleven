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
        'Es_Sin_Alcohol', 'Descuento_Porcentaje',
        'Descuento_Inicio', 'Descuento_Fin', 'Nombre_Promocion',
    ];
    protected $casts = ['Valor_Product' => 'decimal:2', 'Estado_Product' => 'boolean', 'Stock_Product' => 'integer', 'Es_Sin_Alcohol' => 'boolean', 'Descuento_Porcentaje' => 'integer', 'Descuento_Inicio' => 'date:Y-m-d', 'Descuento_Fin' => 'date:Y-m-d'];

    public function scopeAvailable($query)
    {
        return $query->where('Estado_Product', 1)->where('Stock_Product', '>', 0);
    }

    public function discountPercent(): int
    {
        $percent = (int) ($this->Descuento_Porcentaje ?? 0);
        if (!$this->Es_Sin_Alcohol || $percent < 1 || $percent > 95) return 0;

        // Ventanas de vigencia inclusivas, con fecha local colombiana.
        // Si se deja alguna fecha vacía, no existe límite por ese extremo.
        $today = \Carbon\Carbon::today('America/Bogota')->toDateString();
        if ($this->Descuento_Inicio && $today < $this->Descuento_Inicio->format('Y-m-d')) return 0;
        if ($this->Descuento_Fin && $today > $this->Descuento_Fin->format('Y-m-d')) return 0;
        return $percent;
    }

    public function effectivePriceCop(): int
    {
        $base = max(0, (int) round((float) $this->Valor_Product));
        return (int) round($base * (100 - $this->discountPercent()) / 100);
    }

    public function getCategoryAttribute(): string
    {
        if ($this->Es_Sin_Alcohol) return 'Sin alcohol';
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
