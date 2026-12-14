<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\EstadoValidado;

class Evidencia extends Model
{
    protected $fillable = ['estudiante_id', 'tarea_id', 'url', 'descripcion', 'estado_validacion'];

   protected $casts = [
    'estado_validacion' => EstadoValidado::class,
    ];
}
