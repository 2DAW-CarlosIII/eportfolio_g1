<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ModuloFormativo;
use App\Models\CicloFormativo;
class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuario= User::where('name','Ana López')->first();
        $ciclo_formativo_id= CicloFormativo::where('codigo','DAPW3')->pluck('id');
        $modulos_formativos= ModuloFormativo::where('curso_escolar' , 'SEGUNDO')->where('ciclo_formativo_id', $ciclo_formativo_id)->pluck('id');
        foreach ($modulos_formativos as $modulo) {
            $usuario->modulosMatriculados()->attach($modulo);
        }
        $usuarios = User::where('name','!=', 'Ana López')->select('id')->get();
        $modulos_formativos_primero = ModuloFormativo::where('curso_escolar', 'PRIMERO')->where('ciclo_formativo_id', $ciclo_formativo_id)->pluck('id');
        foreach ($usuarios as $user) {
            foreach ($modulos_formativos_primero as $modulo) {
                $user->modulosMatriculados()->attach($modulo);
            }
        }
    }
}
