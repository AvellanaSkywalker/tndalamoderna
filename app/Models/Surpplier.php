<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedores extends Model
{
    protected $table = 'Proveedores_Cat'; //
    protected $primaryKey = 'ID_Proveedor'; //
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

    public function productos(): HasMany
    {
        // La llave foránea en Productos_Cat es ID_Prove
        return $this->hasMany(Producto::class, 'ID_Prove', 'ID_Proveedor');
    }
}