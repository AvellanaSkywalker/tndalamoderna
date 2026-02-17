<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lote extends Model
{
    protected $table = 'Lotes_Cat';
    protected $primaryKey = 'ID_Lote';
    public $timestamps = false;

    protected $fillable = [
        'Num_Lote',
        'Fecha_Caducidad'
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'Lote', 'ID_Lote');
    }
}