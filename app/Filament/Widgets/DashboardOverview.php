<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;

class DashboardOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalContas = \App\Models\ContaPagar::count();
        $contasAbertas = \App\Models\ContaPagar::where('status', '!=', 'pago')->count();
        $receitaMes = \App\Models\ContaPagar::where('status', 'pago')
            ->whereMonth('data_pagamento', now()->month)
            ->sum('valor');
        $despesasPagas = \App\Models\ContaPagar::where('status', 'pago')->sum('valor');
        
        return [
            Stat::make('Total de Usuários', User::count())
                ->description('Usuários cadastrados no sistema')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            
            Stat::make('Contas em Aberto', $contasAbertas)
                ->description('Contas à pagar pendentes')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning'),
            
            Stat::make('Receita do Mês', 'R$ ' . number_format($receitaMes, 2, ',', '.'))
                ->description('Total recebido este mês')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
                
            Stat::make('Total de Contas', $totalContas)
                ->description('Total de contas cadastradas')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('info'),
        ];
    }
}