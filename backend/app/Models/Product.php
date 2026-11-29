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
        'Stock_Product', 'Stock_Minimo', 'Descripcion_Product', 'Estado_Product',
        'Descuento_Porcentaje',
        'Descuento_Inicio', 'Descuento_Fin', 'Nombre_Promocion', 'Fecha_Vencimiento',
    ];
    protected $casts = ['Valor_Product' => 'decimal:2', 'Estado_Product' => 'boolean', 'Stock_Product' => 'integer', 'Stock_Minimo' => 'integer', 'Descuento_Porcentaje' => 'integer', 'Descuento_Inicio' => 'date:Y-m-d', 'Descuento_Fin' => 'date:Y-m-d', 'Fecha_Vencimiento' => 'date:Y-m-d'];

    /** Umbral configurable; por defecto se alertará al haber menos de cinco unidades. */
    public function hasLowStock(): bool
    {
        return (int) $this->Stock_Product < (int) ($this->Stock_Minimo ?? 5);
    }

    public function scopeAvailable($query)
    {
        return $query->where('Estado_Product', 1)->where('Stock_Product', '>', 0);
    }

    /** Porcentaje de descuento que está vigente HOY (0 si no hay o si está fuera de fechas). */
    public function discountPercent(): int
    {
        $percent = (int) ($this->Descuento_Porcentaje ?? 0);
        if ($percent < 1 || $percent > 95) return 0;

        // Ventanas de vigencia inclusivas, con fecha local colombiana.
        // Si se deja alguna fecha vacía, no existe límite por ese extremo.
        $today = \Carbon\Carbon::today('America/Bogota')->toDateString();
        if ($this->Descuento_Inicio && $today < $this->Descuento_Inicio->format('Y-m-d')) return 0;
        if ($this->Descuento_Fin && $today > $this->Descuento_Fin->format('Y-m-d')) return 0;
        return $percent;
    }

    public function hasActiveDiscount(): bool
    {
        return $this->discountPercent() > 0;
    }

    private static $dealsCache = null;

    /**
     * Productos disponibles con descuento vigente HOY, del mayor al menor porcentaje.
     * Usa discountPercent(), así que respeta las fechas de inicio y fin sin proceso aparte:
     * una promoción aparece el día que empieza y desaparece cuando vence.
     */
    public static function activeDeals(int $limit = 0)
    {
        if (self::$dealsCache === null) {
            try {
                self::$dealsCache = static::available()
                    ->where('Descuento_Porcentaje', '>=', 1)
                    ->get()
                    ->filter(fn (Product $p) => $p->hasActiveDiscount())
                    ->sortByDesc(fn (Product $p) => $p->discountPercent())
                    ->values();
            } catch (\Throwable $e) {
                // Si la base de datos no está lista, simplemente no hay avisos.
                self::$dealsCache = collect();
            }
        }
        return $limit > 0 ? self::$dealsCache->take($limit) : self::$dealsCache;
    }

    /** Precio de lista en pesos enteros, SIN descuento. */
    public function effectivePriceCop(): int
    {
        return max(0, (int) round((float) $this->Valor_Product));
    }

    /**
     * Precio final que paga el cliente: el precio de lista con el descuento
     * aplicado si está vigente hoy. Es el precio que se muestra en el catálogo
     * y el que usa el checkout para calcular los subtotales y el total.
     */
    public function finalPriceCop(): int
    {
        $base = $this->effectivePriceCop();
        $percent = $this->discountPercent();
        if ($percent === 0 || $base <= 0) return $base;
        return max(1, (int) round($base * (100 - $percent) / 100));
    }

    /** Se conserva el nombre anterior (lo usa el panel admin); ahora es el precio final real. */
    public function discountedPricePreviewCop(): int
    {
        return $this->finalPriceCop();
    }

    public function getCategoryAttribute(): string
    {
        $name = Str::lower((string) $this->Nombre_Product);
        if (Str::contains($name, ['aguardiente'])) return 'Aguardiente';
        if (Str::contains($name, ['whisky', 'whiskey', 'johnnie'])) return 'Whisky';
        if (Str::contains($name, ['pilsen','paulaner','erdinger','beck', 'baltika','asahi','cusqueña','stella','cerveza'])) return 'Cerveza';
        // Categorías inferidas del nombre: no requieren modificar la base de datos.
        // Utilizar palabras completas para evitar coincidencias como «ron» en «Corona»
        // o «gin» en «Ginger Beer».
        if (preg_match('/\bron\b/u', $name) || Str::contains($name, [
            'bacardi', 'bacardí', 'zacapa', 'viejo de caldas', 'havana club',
            'captain morgan', 'flor de caña', 'diplomatico', 'diplomático',
        ])) return 'Ron';
        if (Str::contains($name, [
            'vodka', 'absolut', 'smirnoff', 'grey goose', 'belvedere', 'ciroc', 'cîroc',
        ])) return 'Vodka';
        if (Str::contains($name, [
            'tequila', 'josé cuervo', 'jose cuervo', 'olmeca', 'don julio',
            'patrón', 'patron', 'herradura', 'casamigos',
        ])) return 'Tequilas';
        if (preg_match('/\bgin\b/u', $name) || Str::contains($name, [
            'ginebra', 'tanqueray', 'beefeater', 'gordon', 'bombay sapphire',
            'hendrick', 'bulldog gin',
        ])) return 'Ginebras';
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
