<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContaPagarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar alguns usuários de exemplo
        $users = \App\Models\User::factory(5)->create();
        
        // Criar contas a pagar para cada usuário
        $users->each(function ($user) {
            \App\Models\ContaPagar::factory(10)->create([
                'user_id' => $user->id,
            ]);
        });
        
        // Criar algumas contas específicas para demonstração
        \App\Models\ContaPagar::create([
            'descricao' => 'Aluguel do escritório',
            'valor' => 1500.00,
            'data_vencimento' => now()->addDays(5),
            'status' => 'pendente',
            'categoria' => 'trabalho',
            'user_id' => $users->first()->id,
        ]);
        
        \App\Models\ContaPagar::create([
            'descricao' => 'Conta de energia elétrica',
            'valor' => 280.50,
            'data_vencimento' => now()->subDays(2),
            'status' => 'vencido',
            'categoria' => 'casa',
            'user_id' => $users->first()->id,
        ]);
    }
}
