<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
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

    public function customer(): BelongsTo
    {
        
        return $this->belongsTo(Customer::class, 'ID_Cliente', 'ID_Cliente');
    }

    public function details(): HasMany
    {
        
        return $this->hasMany(SaleDetail::class, 'ID_Venta', 'ID_Venta');
    }
}