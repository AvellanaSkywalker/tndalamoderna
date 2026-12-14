<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleDetail extends Model
{

    protected $table = 'Detalle_Venta';

    protected $primaryKey = 'ID_Detalle_Venta';

    public $timestamps = false;

    protected $fillable = [
        'ID_Venta',
        'ID_Producto',
        'Cantidad',
        'Precio_Unitario',
        'Subtotal',
        'Descuento'
    ];

    public function sale(): BelongsTo
    {
       
        return $this->belongsTo(Sale::class, 'ID_Venta', 'ID_Venta');
    }

    public function product(): BelongsTo
    {
        
        return $this->belongsTo(Product::class, 'ID_Producto', 'ID_Producto');
    }
}