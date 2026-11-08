<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Product;
use App\Models\Service;
use App\Models\Subscription;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalServices = Service::count();
        $pendingSubscriptions = Subscription::where('status', 'pending')->count();
        $subscriptionsThisMonth = Subscription::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $publishedArticles = Article::where('is_published', true)->count();
        $draftArticles = Article::where('is_published', false)->count();

        return [
            Stat::make('Total pengguna', $totalUsers)
                ->description('Seluruh akun terdaftar')
                ->descriptionColor('gray'),

            Stat::make('Total produk', $totalProducts)
                ->description('Produk di katalog')
                ->descriptionColor('gray'),

            Stat::make('Total layanan', $totalServices)
                ->description('Layanan di katalog')
                ->descriptionColor('gray'),

            Stat::make('Pengajuan pending', $pendingSubscriptions)
                ->description('Perlu ditinjau')
                ->descriptionColor($pendingSubscriptions > 0 ? 'warning' : 'gray'),

            Stat::make('Pengajuan bulan ini', $subscriptionsThisMonth)
                ->description(now()->translatedFormat('F Y'))
                ->descriptionColor('gray'),

            Stat::make('Artikel', "{$publishedArticles} / {$draftArticles}")
                ->description('Publikasi / draft')
                ->descriptionColor('gray'),
        ];
    }
}