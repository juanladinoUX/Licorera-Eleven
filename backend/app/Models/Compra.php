<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tabla compra original: pedidos y su historial. */
class Compra extends Model
{
    protected $table = 'compra';
    protected $primaryKey = 'ID_Compra';
    public $timestamps = false;
    protected $guarded = ['*'];
    protected $casts = ['Fecha_Compra' => 'date', 'Total_Compra' => 'decimal:2'];

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ((string) ($this->Medio_Pago ?? '')) {
            'tarjeta', 'tarjeta_prueba' => 'Tarjeta de crédito / débito',
            'transferencia', 'transferencia_prueba' => 'Nequi / transferencia',
            'efectivo', 'efectivo_prueba' => 'Efectivo',
            default => 'No registrado',
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ((string) ($this->Estado_Pago ?? '')) {
            'Pendiente' => 'Pendiente de confirmación',
            'Pagado' => 'Pagado', // Reservado para una futura integración verificada.
            default => 'No informado',
        };
    }

    public function usuario() { return $this->belongsTo(User::class, 'ID_User', 'ID_user'); }
    public function items() { return $this->hasMany(ProductCompra::class, 'ID_Compra', 'ID_Compra'); }
}
