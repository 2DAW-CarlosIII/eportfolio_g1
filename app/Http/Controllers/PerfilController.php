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
        $usuario = ($id === null)
        ? auth()->user()
        : User::with('modulosMatriculados')->findOrFail($id);
                
        return view('perfil', ['id' => $id, 'usuario' => $usuario]);
    }
}
