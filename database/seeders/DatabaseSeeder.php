<?php

namespace Database\Seeders;

use App\Models\Operadora;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Operadoras
        Operadora::create(['nombre' => 'Tigo']);
        Operadora::create(['nombre' => 'Claro']);

        // Admin
        User::create([
            'nombre' => 'Administrador',
            'email' => 'admin@recargas.com',
            'password' => Hash::make('password'),
            'rol' => 'admin',
        ]);

        // Vendedor de prueba
        User::create([
            'nombre' => 'Vendedor Demo',
            'email' => 'vendedor@recargas.com',
            'password' => Hash::make('password'),
            'rol' => 'vendedor',
        ]);
    }
}
