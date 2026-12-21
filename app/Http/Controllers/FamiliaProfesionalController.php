<?php

namespace App\Http\Controllers;
use App\Http\Requests\FamiliaProfesionalRequest;
use App\Models\FamiliaProfesional;
use Illuminate\Http\Request;
class FamiliaProfesionalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->query('buscar');
        if ($query) {
            $familiasProfesionales = FamiliaProfesional::withCount('ciclos')
                ->where('nombre', 'like', "%{$query}%")
                ->orWhere('codigo', 'like', "%{$query}%")
                ->orderBy('nombre')
                ->get();
        } else {
            $familiasProfesionales = FamiliaProfesional::withCount('ciclos')->orderBy('nombre')->get();
        }
        return view('familias-profesionales.index', ['familiasProfesionales' => $familiasProfesionales]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('familias-profesionales.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FamiliaProfesionalRequest $request)
    {
        $datos = $request->validated();
        FamiliaProfesional::create($datos);
        return redirect()->route('familias-profesionales.index')->with('mensaje', "Familia profesional «{$datos['nombre']}» creada.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $familiaProfesional = FamiliaProfesional::with('ciclos')->findOrFail($id);
        return view('familias-profesionales.show', ['familiaProfesional' => $familiaProfesional]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $familiaProfesional = FamiliaProfesional::findOrFail($id);
        return view('familias-profesionales.edit', ['familiaProfesional' => $familiaProfesional]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FamiliaProfesionalRequest $request, string $id)
    {
        $familiaProfesional = FamiliaProfesional::findOrFail($id);
        $datos = $request->validated();
        $familiaProfesional->update($datos);
        return redirect()->route('familias-profesionales.show', ['id' => $id])->with('mensaje', "Familia profesional «{$datos['nombre']}» actualizada.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
