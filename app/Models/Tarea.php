<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarea extends Model
{
    public function evidencias(): HasMany
    {
        return $this->hasMany(Evidencia::class);
    }

    protected $fillable = ['fecha_apertura', 'fecha_cierre', 'activo', 'observaciones'];

    //casts
    protected $casts = [
        'fecha_apertura' => 'datetime',
        'fecha_cierre' => 'datetime',
        'activo' => 'boolean',
    ];

}
