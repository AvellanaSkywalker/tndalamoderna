<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    protected $table = 'Lotes_Cat';
    protected $primaryKey = 'ID_Lote';
    public $timestamps = false;
    protected $fillable = [
        'Num_Lote',
        'Fecha_Caducidad'
    ];
    public function products(): HasMany
    {
        // Usamos el nombre del modelo en inglés y la llave foránea 'Lote'
        return $this->hasMany(Product::class, 'Lote', 'ID_Lote');
    }
}