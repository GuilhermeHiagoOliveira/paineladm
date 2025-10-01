<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContaPagar>
 */
class ContaPagarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categorias = ['alimentacao', 'transporte', 'saude', 'educacao', 'lazer', 'casa', 'trabalho', 'outros'];
        
        $dataVencimento = $this->faker->dateTimeBetween('-30 days', '+60 days');
        $isPago = $this->faker->boolean(60); // 60% chance de estar pago
        $dataPagamento = null;
        $status = 'pendente';
        
        if ($isPago) {
            $dataPagamento = $this->faker->dateTimeBetween('now', '+30 days');
            $status = 'pago';
        } elseif ($dataVencimento < now()) {
            $status = 'vencido';
        }
        
        return [
            'descricao' => $this->faker->randomElement([
                'Pagamento de aluguel',
                'Conta de luz',
                'Conta de água',
                'Internet banda larga',
                'Plano de saúde',
                'Supermercado',
                'Combustível',
                'Material de escritório',
                'Curso online',
                'Academia',
                'Restaurante',
                'Farmácia',
            ]),
            'valor' => $this->faker->randomFloat(2, 50, 2000),
            'data_vencimento' => $dataVencimento,
            'data_pagamento' => $dataPagamento,
            'status' => $status,
            'categoria' => $this->faker->randomElement($categorias),
            'observacoes' => $this->faker->optional(0.3)->sentence(),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
