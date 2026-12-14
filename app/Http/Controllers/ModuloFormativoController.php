<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModuloFormativoRequest;
use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModuloFormativoController extends Controller
{

public function index(Request $request): View
{
    $consulta = ModuloFormativo::query();

    if ($request->filled('curso')) {
        $consulta->where('curso_escolar', $request->curso);
    }

    $modulosFormativos = $consulta->get();

    $totalModulos = $modulosFormativos->count();
    $totalHoras = $modulosFormativos->sum('horas_totales');

    return view('modulos-formativos.index', [
        'modulosFormativos' => $modulosFormativos,
        'totalModulos' => $totalModulos,
        'totalHoras' => $totalHoras,
    ]);
}

public function show(int $id): View
{
    $moduloFormativo = ModuloFormativo::findOrFail($id);

    $cicloFormativo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id);

    return view('modulos-formativos.show', [
        'moduloFormativo' => $moduloFormativo,
        'id' => $id,
        'codigoCiclo' => $cicloFormativo->codigo,
    ]);
}

    public function create(): View
    {
        return view('modulos-formativos.create');
    }

    public function edit(int $id): View
{
    $moduloFormativo = ModuloFormativo::findOrFail($id);

    $cicloFormativo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id);

    return view('modulos-formativos.edit', [
        'moduloFormativo' => $moduloFormativo,
        'id' => $id,
        'codigoCiclo' => $cicloFormativo->codigo,
    ]);
}
    public function store(ModuloFormativoRequest $request)
    {
        $datos = $request->validated();
        $this->modulosFormativos[] = $datos;
        return redirect()->route('modulos-formativos.index')->with('mensaje', "Módulo formativo «{$datos['nombre']}» creado.");
    }

    public function update(ModuloFormativoRequest $request, int $id)
{
    $moduloFormativo = ModuloFormativo::findOrFail($id);

    $datos = $request->validated();

    return redirect()->route('modulos-formativos.show', $moduloFormativo->id)
        ->with('mensaje', "Módulo formativo «{$datos['nombre']}» actualizado.");
}
}