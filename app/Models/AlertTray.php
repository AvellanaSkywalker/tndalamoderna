<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertTray extends Model
{
    protected $table = 'Bandeja_Alertas';
    protected $primaryKey = 'ID_Alerta';
    public $timestamps = false;
    protected $fillable = [
        'Resuelta',
        'Mensaje',
        'Tipo_Alerta',
        'Fecha_Generada'
    ];

    protected $casts = [
        'Fecha_Generada' => 'datetime'
    ];
}