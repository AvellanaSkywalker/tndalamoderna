<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    
    protected $table = 'Proveedores_Cat';

    protected $primaryKey = 'ID_Proveedor';

    public $timestamps = false; 

    protected $fillable = [
        'Nombre_Proveedor',
        'Descripcion_Proveedor',
        'Telefono_Proveedor',
        'Calle',
        'Numero_Calle',
        'Codigo_Postal',
        'Ciudad_Delegacion',
        'Proveedor_Activo'
    ];

    protected $casts = [
        'Proveedor_Activo' => 'boolean',
        'Codigo_Postal' => 'integer' 
    ];

    public function products(): HasMany
    {
        
        return $this->hasMany(Product::class, 'ID_Prove', 'ID_Proveedor');
    }
}