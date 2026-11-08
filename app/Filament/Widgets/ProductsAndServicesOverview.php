<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Service;
use Filament\Widgets\ChartWidget;

class ProductsAndServicesOverview extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Status aktif produk & layanan';

    protected int|string|array $columnSpan = 1;

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $activeProducts = Product::where('is_active', true)->count();
        $inactiveProducts = Product::where('is_active', false)->count();
        $activeServices = Service::where('is_active', true)->count();
        $inactiveServices = Service::where('is_active', false)->count();

        return [
            'datasets' => [
                [
                    'label' => 'Aktif',
                    'data' => [$activeProducts, $activeServices],
                    'backgroundColor' => '#1e40af',
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Nonaktif',
                    'data' => [$inactiveProducts, $inactiveServices],
                    'backgroundColor' => '#cbd5e1',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => ['Produk', 'Layanan'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}