<?php

namespace App\Filament\Widgets;

use App\Models\Subscription;
use Filament\Widgets\ChartWidget;

class SubscriptionsByStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Pengajuan berdasarkan status';

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $pending = Subscription::where('status', 'pending')->count();
        $approved = Subscription::where('status', 'approved')->count();
        $rejected = Subscription::where('status', 'rejected')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Pengajuan',
                    'data' => [$pending, $approved, $rejected],
                    'backgroundColor' => [
                        '#f59e0b',
                        '#10b981',
                        '#ef4444',
                    ],
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['Menunggu', 'Disetujui', 'Ditolak'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}