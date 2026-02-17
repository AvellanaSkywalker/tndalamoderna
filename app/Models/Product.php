<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $table = 'Productos_Cat';
    protected $primaryKey = 'ID_Producto';
    public $timestamps = false;

    protected $fillable = [
        'Nombre_Producto',
        'Descripcion_Producto',
        'ID_Prove',
        'Precio_Compra',
        'Precio_Venta',
        'Cantidad',
        'Lote',
        'Producto_Activo'
    ];

    protected $casts = [
        'Producto_Activo' => 'boolean',
        'Precio_Compra' => 'decimal:2',
        'Precio_Venta' => 'decimal:2'
    ];

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedores::class, 'ID_Prove', 'ID_Proveedor');
    }

    public function loteRelacion(): BelongsTo
    {
        return $this->belongsTo(Lote::class, 'Lote', 'ID_Lote');
    }
}