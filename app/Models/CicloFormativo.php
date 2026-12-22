<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class CicloFormativo extends Model
{
    protected $fillable = ['familia_profesional_id', 'nombre', 'codigo', 'grado', 'descripcion'];
    //nombre de la tabla
    protected $table = 'ciclos_formativos';

     public function familia(): BelongsTo
    {
        return $this->belongsTo(FamiliaProfesional::class, 'familia_profesional_id');
    }

    public function modulos(): HasMany
    {
        return $this->hasMany(ModuloFormativo::class,'ciclo_formativo_id');
    }
}
