<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'Clientes_Cat';
    
    protected $primaryKey = 'ID_Cliente';

    public $timestamps = false; 

    protected $fillable = [
        'Nombre',
        'Apellido_Paterno',
        'Apellido_Materno',
        'Numero_Telefono',
        'Cliente_Activo'
    ];
    protected $casts = [
        'Cliente_Activo' => 'boolean'
    ];
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'ID_Cliente', 'ID_Cliente');
    }
}