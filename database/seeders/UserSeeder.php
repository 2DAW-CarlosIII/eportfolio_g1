<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    private array $users = [
        [
            'name' => 'Ana López',
            'email' => 'ana.lopez@marcapersonalfp.test',
            'password' => 'ana-secreta',
        ],
       
    ];
    public function run(): void
    {
        foreach ($this->users as $user) {
            User::create($user);
        }
    }
}
