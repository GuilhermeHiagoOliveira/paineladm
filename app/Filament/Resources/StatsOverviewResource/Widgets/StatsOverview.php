<?php

namespace App\Filament\Resources\StatsOverviewResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total de Usuários', \App\Models\User::count())
                ->description('Usuários cadastrados no sistema')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            
            Stat::make('Contas em Aberto', '12')
                ->description('Contas à pagar pendentes')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning'),
            
            Stat::make('Receita do Mês', 'R$ 25.000,00')
                ->description('Total recebido este mês')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
                
            Stat::make('Despesas Pagas', 'R$ 8.500,00')
                ->description('Total de despesas pagas')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('danger'),
        ];
    }
}
