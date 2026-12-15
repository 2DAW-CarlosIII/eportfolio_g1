<?php

namespace Database\Seeders;
use App\Models\User;
use App\Models\ModuloFormativo;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class MatriculaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $ana = User::findOrFail(1);

    $modulosSegundo = ModuloFormativo::where('ciclo_formativo_id', 91)
        ->where('curso_escolar', 'SEGUNDO')
        ->pluck('id');

    $ana->modulosMatriculados()->sync($modulosSegundo);


    $otrosUsuarios = User::whereIn('id', [2, 3, 4])->get();

    $modulosPrimero = ModuloFormativo::where('ciclo_formativo_id', 91)
        ->where('curso_escolar', 'PRIMERO')
        ->pluck('id');

    foreach ($otrosUsuarios as $usuario) {
        $usuario->modulosMatriculados()->sync($modulosPrimero);
    }
}
}
