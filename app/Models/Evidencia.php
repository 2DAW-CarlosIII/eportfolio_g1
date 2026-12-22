<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\EstadoValidado;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evidencia extends Model
{
    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'estudiante_id');
    }

    public function tarea(): BelongsTo
    {
        return $this->belongsTo(Tarea::class);
    }

    protected $fillable = ['estudiante_id', 'tarea_id', 'url', 'descripcion', 'estado_validacion'];

   protected $casts = [
    'estado_validacion' => EstadoValidado::class,
    ];
}
