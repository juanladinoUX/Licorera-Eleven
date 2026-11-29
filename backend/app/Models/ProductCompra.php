<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** La tabla no tiene clave primaria. Se inserta mediante Query Builder debido a que no tiene clave primaria. */
class ProductCompra extends Model
{
    protected $table = 'product_compra';
    public $timestamps = false;
    protected $guarded = ['*'];
    public $incrementing = false;

    public function compra() { return $this->belongsTo(Compra::class, 'ID_Compra', 'ID_Compra'); }
    public function producto() { return $this->belongsTo(Product::class, 'ID_Product', 'ID_Product'); }
}
