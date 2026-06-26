<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'servicios';

    // La BD usa create_at/update_at (no los estándar de Laravel)
    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'nombre',
        'precio',
        'estado',
        'requiere_autorizacion',
    ];

    protected $casts = [
        'estado'               => 'boolean',
        'requiere_autorizacion'=> 'boolean',
        'precio'               => 'decimal:2',
    ];
}