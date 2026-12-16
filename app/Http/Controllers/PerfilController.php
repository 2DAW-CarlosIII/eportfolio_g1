<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function __invoke(Request $request, $id = null)
    {
        if ($id) {
            $usuario = User::with('modulosMatriculados')->findOrFail($id);
        } else {
            if (!auth()->check()) {
                return redirect()->route('login');
            }

            $usuario = auth()->user()->load('modulosMatriculados');
        }

        return view('perfil', [
            'id' => $id,
            'usuario' => $usuario
        ]);
    }
}