<?php

namespace App\Http\Controllers;

use App\Enums\EstadoValidado;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\EvidenciaRequest;
use

class EvidenciaController extends Controller
{

    public function index(): View
    {
        return view('evidencias.index', ['evidencias' => $this->evidencias]);
    }

        public function show(int $id): View
    {
        abort_unless(isset($this->evidencias[$id]), 404);

        return view('evidencias.show', ['id' => $id, 'evidencia' => $this->evidencias[$id]]);
    }

        public function create(): View
    {
        return view('evidencias.create');
    }

        public function edit(int $id): View
    {
        abort_unless(isset($this->evidencias[$id]), 404);

        return view('evidencias.edit', ['id' => $id, 'evidencia' => $this->evidencias[$id]]);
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
        abort_unless(isset($this->evidencias[$id]), 404);

        $datos = $request->validated();

        // Aquí se actualizaría en la base de datos.

        return redirect()->route('evidencias.show', $id)
             ->with('mensaje', "Evidencia «{$datos['descripcion']}» actualizada.");
    }

}
