<?php

namespace App\Http\Controllers;

use App\Enums\EstadoValidado;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\EvidenciaRequest;
use App\Models\Evidencia;

class EvidenciaController extends Controller
{

    public function index(Request $request): View
    {   
        $consulta = Evidencia::with(['estudiante', 'tarea']);
        if($request->filled('estado')){
            $consulta->where('estado_validacion', $request->input('estado'));
        }
        return view('evidencias.index', ['evidencias' => $consulta->get()]);
    }

        public function show(int $id): View
    {
        $evidencia = Evidencia::with(['estudiante', 'tarea'])->findOrFail($id);

        return view('evidencias.show', ['id' => $evidencia->id, 'evidencia' => $evidencia]);
    }

        public function create(): View
    {
        return view('evidencias.create');
    }

        public function edit(int $id): View
    {
        $evidencia = Evidencia::findOrFail($id);

        return view('evidencias.edit', ['id' => $evidencia->id, 'evidencia' => $evidencia]);
    }
    
    public function store(EvidenciaRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        // Aquí se guardaría en la base de datos.

        return redirect()->route('evidencias.index')
            ->with('mensaje', "Evidencia «{$datos['descripcion']}» creada.");
            
    }

    public function update(EvidenciaRequest $request, int $id): RedirectResponse
    {
        $evidencia = Evidencia::findOrFail($id);

        $datos = $request->validated();

        // Aquí se actualizaría en la base de datos.

        return redirect()->route('evidencias.show', $id)
             ->with('mensaje', "Evidencia «{$datos['descripcion']}» actualizada.");
    }

}
