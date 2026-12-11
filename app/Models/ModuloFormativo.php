<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuloFormativo extends Model
{
    protected $fillable = ['ciclo_formativo_id', 'nombre', 'codigo', 'descripcion', 'horas_totales', 'curso_escolar', 'centro', 'docente_id', 'descripcion'];
    //nombre de la tabla
    protected $table = 'modulos_formativos';
    //casts
    protected $casts = [
        'horas_totales' => 'integer',
    ];
}
