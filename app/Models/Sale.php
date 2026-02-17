<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venta extends Model
{
    protected $table = 'Ventas';
    protected $primaryKey = 'ID_Venta';
    public $timestamps = false;

    protected $fillable = [
        'ID_Cliente',
        'Fecha_y_Hora_Venta',
        'Total',
        'Pago',
        'Cambio'
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'ID_Cliente', 'ID_Cliente');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'ID_Venta', 'ID_Venta');
    }
}