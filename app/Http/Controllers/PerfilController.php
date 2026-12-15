<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PerfilController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, $id = null)
    {
        $usuario = $id === null
        ? auth()->user()
        : User::findOrFail($id);
        $modulos = DB::table('matriculas')->where('estudiante_id', '=', $usuario->id)->select('nombre')->get();
        return view('perfil', ['id' => $id, 'usuario' => $usuario, 'modulos' => $modulos]);
    }
}
