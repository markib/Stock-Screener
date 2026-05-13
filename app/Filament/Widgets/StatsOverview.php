<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\ScreeningResult;
use App\Models\ScreeningCriteria;
use App\Models\Stock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalStocks = Stock::count();
        $activeStocks = Stock::where('is_active', true)->count();
        $totalCriteria = ScreeningCriteria::count();
        $totalScreenings = ScreeningResult::count();

        return [
            Stat::make('Total Stocks', number_format($totalStocks))
                ->description('All stocks in database')
                ->icon('heroicon-o-chart-bar'),
            Stat::make('Active Stocks', number_format($activeStocks))
                ->description('Currently tracked')
                ->icon('heroicon-o-check-circle')
                ->color('success'),
            Stat::make('Screening Criteria', number_format($totalCriteria))
                ->description('Active filters')
                ->icon('heroicon-o-funnel'),
            Stat::make('Screenings Run', number_format($totalScreenings))
                ->description('Total screenings performed')
                ->icon('heroicon-o-calculator'),
        ];
    }
}
