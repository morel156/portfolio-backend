<?php

namespace App\Filament\Widgets;

use App\Models\Visitor;
use Filament\Widgets\ChartWidget;

class VisitorsChart extends ChartWidget
{
    protected ?string $heading = 'Visites (14 derniers jours)';

    protected ?string $pollingInterval = '60s';

    protected function getData(): array
    {
        $labels = [];
        $values = [];

        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i)->startOfDay();
            $labels[] = $day->format('d/m');
            $values[] = Visitor::whereBetween('created_at', [
                $day,
                (clone $day)->endOfDay(),
            ])->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Visites',
                    'data' => $values,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.15)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
