<?php

namespace App\Http\Controllers;

use App\Http\Requests\CicloFormativoRequest;
use App\Models\CicloFormativo;
use App\Models\FamiliaProfesional;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CicloFormativoController extends Controller
{
    public function index(Request $request): View
    {
        $grado = $request->query('grado');

        if ($grado) {
            $ciclosFormativos = CicloFormativo::where('grado', $grado)->get();
        } else {
            $ciclosFormativos = CicloFormativo::all();
        }

        return view('ciclos-formativos.index', [
            'ciclosFormativos' => $ciclosFormativos,
            'total' => $ciclosFormativos->count(),
        ]);
    }

    public function show(int $id): View
    {
        $ciclo = CicloFormativo::findOrFail($id);
        $familia = FamiliaProfesional::find($ciclo->familia_profesional_id);

        return view('ciclos-formativos.show', [
            'ciclo' => $ciclo,
            'familia' => $familia,
            'id' => $id,
        ]);
    }

    public function create(): View
    {
        return view('ciclos-formativos.create');
    }

    public function edit(int $id): View
    {
        $ciclo = CicloFormativo::findOrFail($id);
        $familia = FamiliaProfesional::find($ciclo->familia_profesional_id);

        return view('ciclos-formativos.edit', [
            'ciclo' => $ciclo,
            'familia' => $familia,
            'id' => $id,
        ]);
    }

    public function store(CicloFormativoRequest $request): RedirectResponse
    {
        $ciclo = $request->validated();

        return redirect()->route('ciclos-formativos.index')
            ->with('mensaje', "Ciclo formativo «{$ciclo['nombre']}» creado.");
    }

    public function update(CicloFormativoRequest $request, int $id): RedirectResponse
    {
        CicloFormativo::findOrFail($id);

        $ciclo = $request->validated();

        return redirect()->route('ciclos-formativos.show', $id)
            ->with('mensaje', "Ciclo formativo «{$ciclo['nombre']}» actualizado.");
    }
}