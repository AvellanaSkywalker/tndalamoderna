<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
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

    public function supplier(): BelongsTo
    {
        
        return $this->belongsTo(Supplier::class, 'ID_Prove', 'ID_Proveedor');
    }
    
    public function batch(): BelongsTo
    {
        
        return $this->belongsTo(Batch::class, 'Lote', 'ID_Lote');
    }
}