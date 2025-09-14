<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\PriceBookItem;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalProjects = Project::count();
        $activeProjects = Project::whereIn('status', ['planning', 'active'])->count();
        $totalBudget = Project::sum('budget');
        $totalActualCost = Project::sum('actual_cost');
        $totalPriceBookItems = PriceBookItem::where('is_active', true)->count();
        $totalCategories = Category::where('is_active', true)->count();

        $budgetVariance = $totalBudget > 0 ? (($totalActualCost - $totalBudget) / $totalBudget) * 100 : 0;

        return [
            Stat::make('Total Projects', $totalProjects)
                ->description('All projects in system')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('primary'),

            Stat::make('Active Projects', $activeProjects)
                ->description('Currently planning or in progress')
                ->descriptionIcon('heroicon-m-play')
                ->color('success'),

            Stat::make('Total Budget', '₦' . number_format($totalBudget, 2))
                ->description('Combined project budgets')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),

            Stat::make('Budget Variance', number_format($budgetVariance, 1) . '%')
                ->description($budgetVariance > 0 ? 'Over budget' : 'Under budget')
                ->descriptionIcon($budgetVariance > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($budgetVariance > 0 ? 'danger' : 'success'),

            Stat::make('Price Book Items', $totalPriceBookItems)
                ->description('Available construction items')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('warning'),

            Stat::make('Categories', $totalCategories)
                ->description('Project categories')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('secondary'),
        ];
    }
}
