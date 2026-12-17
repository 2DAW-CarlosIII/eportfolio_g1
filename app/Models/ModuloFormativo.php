<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;
use App\Models\CicloFormativo;

class ModuloFormativo extends Model
{
    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'matriculas', 'modulo_formativo_id', 'estudiante_id')->withTimestamps();
    }

    public function ciclo(): BelongsTo
    {
        return $this->belongsTo(CicloFormativo::class, 'ciclo_formativo_id');
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'docente_id');
    }

    protected $fillable = ['ciclo_formativo_id', 'nombre', 'codigo', 'horas_totales', 'curso_escolar', 'centro', 'docente_id', 'descripcion'];

    //nombre de la tabla
    protected $table = 'modulos_formativos';

    //casts
    protected $casts = [
        'horas_totales' => 'integer',
    ];
}
