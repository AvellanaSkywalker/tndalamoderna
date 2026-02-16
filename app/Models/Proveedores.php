<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proveedores extends Model
{
    protected $table = 'Proveedores_Cat';
    protected $primaryKey = 'ID_Proveedor';
    public $incrementing = true;
    protected $keytype = int;
    puclic $timestamps = true;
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
        'Codigo_Postal' => 'string'
    ];

    public function productos( ):HasMany
    {
        return $this->hasMany(Productos::class, 'ID_Proveedor', 'ID_Proveedor');
    }

}