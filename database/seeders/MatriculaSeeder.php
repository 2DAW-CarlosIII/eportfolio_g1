<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ModuloFormativo;
use App\Models\CicloFormativo;

class MatriculaSeeder extends Seeder
{

    public function run(): void
    {
        $user = User::find(1);
        $users = User::where('id', '>', 1)->get();
        $cicloId = CicloFormativo::where('codigo', 'DAPW3')->pluck('id')->first();

        if ($user && $cicloId) {
            $modulosSegundo = ModuloFormativo::where('curso_escolar', 'SEGUNDO')->where('ciclo_formativo_id', $cicloId)->pluck('id');

            $user->modulosMatriculados()->attach($modulosSegundo);
        }
        if ($users->isNotEmpty() && $cicloId) {
            $modulosPrimero = ModuloFormativo::where('curso_escolar', 'PRIMERO')->where('ciclo_formativo_id', $cicloId)->pluck('id');

            foreach ($users as $user) {
                $user->modulosMatriculados()->attach($modulosPrimero);
            }
        }
    }
}
