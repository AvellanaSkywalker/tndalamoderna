<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleVenta extends Model
{
    protected $table = 'Detalle_Venta';
    protected $primaryKey = 'ID_Detalle_Venta';
    public $timestamps = false;

    protected $fillable = [
        'ID_Venta',
        'ID_Producto',
        'Cantidad',
        'Precio_Unitario'
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'ID_Venta', 'ID_Venta');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'ID_Producto', 'ID_Producto');
    }
}