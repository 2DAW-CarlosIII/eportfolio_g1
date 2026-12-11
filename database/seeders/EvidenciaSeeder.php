<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\EstadoValidado;
use App\Models\Evidencia;

class EvidenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    private array $evidencias = [
        ['estudiante_id' => 1, 'tarea_id' => 1, 'url' => 'https://example.com/evidencias/1',
        'descripcion' => 'Instalación de Laravel y desarrollo colaborativo con GitHub', 'estado_validacion' => EstadoValidado::VALIDADA],
        ['estudiante_id' => 1, 'tarea_id' => 2, 'url' => 'https://example.com/evidencias/2',
        'descripcion' => 'Configuración del proyecto y comando propio de Artisan', 'estado_validacion' => EstadoValidado::VALIDADA],
        ['estudiante_id' => 1, 'tarea_id' => 3, 'url' => 'https://example.com/evidencias/3',
        'descripcion' => 'Rutas con nombre, grupos y restricciones', 'estado_validacion' => EstadoValidado::PENDIENTE],
        ['estudiante_id' => 2, 'tarea_id' => 1, 'url' => 'https://example.com/evidencias/4',
        'descripcion' => 'Instalación de Laravel en el ePortfolio del grupo', 'estado_validacion' => EstadoValidado::VALIDADA],
        ['estudiante_id' => 2, 'tarea_id' => 2, 'url' => 'https://example.com/evidencias/5',
        'descripcion' => 'Fichero de configuración propio', 'estado_validacion' => EstadoValidado::RECHAZADA],
        ['estudiante_id' => 3, 'tarea_id' => 1, 'url' => 'https://example.com/evidencias/6',
        'descripcion' => 'Pull request revisado por un compañero', 'estado_validacion' => EstadoValidado::ASIGNADA],
        ['estudiante_id' => 3, 'tarea_id' => 3, 'url' => 'https://example.com/evidencias/7',
        'descripcion' => 'Respuesta en JSON con la configuración', 'estado_validacion' => EstadoValidado::PENDIENTE],
        ['estudiante_id' => 4, 'tarea_id' => 2, 'url' => 'https://example.com/evidencias/8',
        'descripcion' => 'Layout con la plantilla del grupo', 'estado_validacion' => EstadoValidado::VALIDADA],
    ];
    public function run(): void
    {
        Evidencia::truncate();
        foreach ($this->evidencias as $evidencia) {
            Evidencia::create($evidencia);
        }   
    }
}
