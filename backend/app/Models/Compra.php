<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tabla compra original: historial y registros del ejercicio académico. */
class Compra extends Model
{
    protected $table = 'compra';
    protected $primaryKey = 'ID_Compra';
    public $timestamps = false;
    protected $guarded = ['*'];
    protected $casts = ['Fecha_Compra' => 'date', 'Total_Compra' => 'decimal:2'];

    public function usuario() { return $this->belongsTo(User::class, 'ID_User', 'ID_user'); }
    public function items() { return $this->hasMany(ProductCompra::class, 'ID_Compra', 'ID_Compra'); }
}
