<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar usuário administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@turisthermas.com',
            'password' => bcrypt('password123'),
            'email_verified_at' => now(),
        ]);

        // Executar seeders
        $this->call([
            PacoteSeeder::class,
            PostSeeder::class,
        ]);
    }
}
