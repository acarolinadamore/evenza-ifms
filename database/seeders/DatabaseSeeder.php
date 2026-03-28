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
        // Super Admin (desenvolvedor) - sem organização
        User::factory()->create([
            'name' => 'Ana Carolina',
            'email' => 'acarolinadamore@gmail.com',
            'password' => bcrypt('admin123'),
            'role' => 'superadmin',
            'organizacao_id' => null,
        ]);

        // Criar uma organização de exemplo com Evenza Pro
        $organizacao = \App\Models\Organizacao::create([
            'nome' => 'IFMS Campo Grande',
            'tipo' => 'instituicao_ensino',
            'status' => 'ativo',
            'contato_responsavel' => 'Coordenação de Eventos',
            'email_responsavel' => 'eventos@ifms.edu.br',
        ]);

        // Admin da organização de exemplo
        User::factory()->create([
            'name' => 'Administrador IFMS',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
            'role' => 'administrador',
            'organizacao_id' => $organizacao->id,
        ]);

        // Organizador da organização de exemplo
        User::factory()->create([
            'name' => 'Organizador IFMS',
            'email' => 'usuario@gmail.com',
            'password' => bcrypt('usuario123'),
            'role' => 'organizador',
            'organizacao_id' => $organizacao->id,
        ]);
    }
}
