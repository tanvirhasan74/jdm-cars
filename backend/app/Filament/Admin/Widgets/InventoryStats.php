<?php

namespace App\Filament\Admin\Widgets;

use App\Models\AuctionInformation;
use App\Models\Car;
use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InventoryStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalInventory = Car::whereIn('status', ['imported', 'listed', 'reserved'])->count();
        $soldThisMonth = Car::where('status', 'sold')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();
        $monthlyRevenue = (float) Car::where('status', 'sold')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('price');
        $avgAuctionGrade = (float) AuctionInformation::query()
            ->whereNotNull('inspection_grade')
            ->avg('inspection_grade');
        $openInquiries = Inquiry::whereIn('status', ['new', 'in_progress'])->count();

        return [
            Stat::make('Total inventory', $totalInventory)
                ->description('Listed, imported, or reserved')
                ->color('info'),
            Stat::make('Sold this month', $soldThisMonth)
                ->description('Status = sold, updated this month')
                ->color('success'),
            Stat::make('Monthly sales (USD)', '$' . number_format($monthlyRevenue, 0))
                ->description('Sum of sold prices this month')
                ->color('success'),
            Stat::make('Avg auction grade', $avgAuctionGrade ? number_format($avgAuctionGrade, 2) : '—')
                ->description('Across recorded auction info')
                ->color('warning'),
            Stat::make('Open inquiries', $openInquiries)
                ->description('New or in progress')
                ->color($openInquiries > 0 ? 'warning' : 'gray'),
        ];
    }
}
