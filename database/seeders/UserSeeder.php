<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::truncate();
        User::factory()->create([
            'name' => 'Ana López',
            'email' => 'ana.lopez@eportfolio.test',
            'password' => bcrypt('ana-secreta'),
        ]); 
        User::factory()->count(3)->create();
    }
}
