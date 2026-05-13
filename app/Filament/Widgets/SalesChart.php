<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class SalesChart extends ChartWidget
{
    protected static ?string $heading = 'Chart';

    protected function getData(): array
    {
    return [
        'datasets' => [
            [
                'label' => 'Vendas Realizadas',
                'data' => [
                    // Aqui você pode colocar lógica do banco, 
                    // mas para testar agora, vamos colocar números manuais:
                    12, 19, 3, 5, 2, 3, 15 
                ],
                'backgroundColor' => '#36A2EB', // Cor das barras (Azul)
            ],
        ],
        'labels' => ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul'], // Meses no rodapé
    ];
}

    protected function getType(): string
    {
        return 'bar';
    }
}
