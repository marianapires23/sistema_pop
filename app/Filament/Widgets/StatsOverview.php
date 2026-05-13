<?php

namespace App\Filament\Widgets;

use App\Models\Sale; // Importe o seu Model
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            // Mostra o total de registros na tabela
            Stat::make('Total de Vendas', Sale::count())
                ->description('Vendas acumuladas')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            // Mostra a soma da coluna 'valor'
            Stat::make('Faturamento Total', 'R$ ' . number_format(Sale::sum('valor'), 2, ',', '.')),
            
            // Exemplo de filtro (vendas pendentes)
            Stat::make('Pendentes', Sale::where('status', 'pendente')->count())
                ->color('warning'),
        ];
    }
}
