<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class servicios extends Model
{
    protected $table = "servicios";

    protected $fillable = [
    	'id',	
        'codigos',	
        'nombres',
        'estados',
        'requiereAutorizacion',	
        'tipoServicio'	,
        'esVacuna',	
        'fechaRegistro',	
        'fechaUltimaAuctualizacion',	
        'sexoAplica',	
    ];

}
