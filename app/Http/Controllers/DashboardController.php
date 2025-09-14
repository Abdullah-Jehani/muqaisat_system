<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PriceBookItem;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'totalProjects' => Project::count(),
            'activeProjects' => Project::whereIn('status', ['planning', 'active'])->count(),
            'totalBudget' => Project::sum('budget'),
            'totalActualCost' => Project::sum('actual_cost'),
            'totalPriceBookItems' => PriceBookItem::where('is_active', true)->count(),
            'totalCategories' => Category::where('is_active', true)->count(),
        ];

        $budgetVariance = $stats['totalBudget'] > 0 
            ? (($stats['totalActualCost'] - $stats['totalBudget']) / $stats['totalBudget']) * 100 
            : 0;

        $stats['budgetVariance'] = $budgetVariance;

        $categories = Category::with(['projects', 'priceBookItems'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $recentProjects = Project::with('category')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $projectsByStatus = Project::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $projectsByCategory = Category::withCount('projects')
            ->where('is_active', true)
            ->whereHas('projects')
            ->orderBy('projects_count', 'desc')
            ->get();

        // More meaningful chart data
        $chartData = [
            'projectStatus' => [
                'active' => $projectsByStatus['active']->count ?? 0,
                'planning' => $projectsByStatus['planning']->count ?? 0,
                'completed' => $projectsByStatus['completed']->count ?? 0,
                'on_hold' => $projectsByStatus['on_hold']->count ?? 0,
                'cancelled' => $projectsByStatus['cancelled']->count ?? 0,
            ],
            'categorySpending' => $projectsByCategory->map(function($category) {
                return [
                    'name' => $category->name,
                    'budget' => $category->projects()->sum('budget'),
                    'actual' => $category->projects()->sum('actual_cost'),
                ];
            }),
            'projectProgress' => $recentProjects->map(function($project) {
                return [
                    'name' => $project->name,
                    'progress' => $project->progress_percentage,
                ];
            }),
            'monthlySpending' => $this->getMonthlySpendingData(),
            'regionalDistribution' => $this->getRegionalDistributionData(),
            'costTrends' => $this->getCostTrendsData(),
            'performanceMetrics' => $this->getPerformanceMetrics(),
        ];

        return view('dashboard.index', compact(
            'stats',
            'categories',
            'recentProjects',
            'projectsByStatus',
            'projectsByCategory',
            'chartData'
        ));
    }

    public function priceBook(Request $request): View
    {
        $query = PriceBookItem::with('category')
            ->where('is_active', true);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->get('category'));
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('base_price', '>=', $request->get('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('base_price', '<=', $request->get('max_price'));
        }

        $priceBookItems = $query->orderBy('name')->paginate(20);
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('dashboard.price-book', compact('priceBookItems', 'categories'));
    }

    public function projects(Request $request): View
    {
        $query = Project::with('category');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('project_code', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('contractor', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->get('category'));
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Region filter
        if ($request->filled('region')) {
            $query->where('region', $request->get('region'));
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(20);
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        
        $statuses = ['planning', 'active', 'completed', 'on_hold', 'cancelled'];
        $regions = Project::select('region')->distinct()->whereNotNull('region')->pluck('region');

        return view('dashboard.projects', compact('projects', 'categories', 'statuses', 'regions'));
    }

    public function insights(): View
    {
        $insights = [
            'mostExpensiveProjects' => Project::with('category')
                ->orderBy('budget', 'desc')
                ->limit(5)
                ->get(),
            'projectsOverBudget' => Project::whereColumn('actual_cost', '>', 'budget')
                ->with('category')
                ->orderBy('total_budget_variance', 'desc')
                ->limit(5)
                ->get(),
            'mostUsedPriceBookItems' => PriceBookItem::with('category')
                ->withCount('projectItems')
                ->orderBy('project_items_count', 'desc')
                ->limit(5)
                ->get(),
            'categorySpending' => Category::withSum('projects', 'budget')
                ->withSum('projects', 'actual_cost')
                ->where('is_active', true)
                ->whereHas('projects')
                ->orderBy('projects_sum_budget', 'desc')
                ->get(),
        ];

        return view('dashboard.insights', compact('insights'));
    }

    private function getMonthlySpendingData()
    {
        $months = [];
        $budgets = [];
        $actuals = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');
            
            $monthBudget = Project::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('budget');
            $budgets[] = $monthBudget;
            
            $monthActual = Project::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('actual_cost');
            $actuals[] = $monthActual;
        }
        
        return [
            'months' => $months,
            'budgets' => $budgets,
            'actuals' => $actuals,
        ];
    }

    private function getRegionalDistributionData()
    {
        return Project::selectRaw('region, COUNT(*) as count, SUM(budget) as total_budget')
            ->whereNotNull('region')
            ->groupBy('region')
            ->get()
            ->map(function($item) {
                return [
                    'region' => $item->region,
                    'count' => $item->count,
                    'budget' => $item->total_budget,
                ];
            });
    }

    private function getCostTrendsData()
    {
        $categories = Category::with('priceBookItems')->get();
        $trends = [];
        
        foreach ($categories as $category) {
            $avgPrice = $category->priceBookItems()->avg('base_price');
            $itemCount = $category->priceBookItems()->count();
            
            $trends[] = [
                'category' => $category->name,
                'avgPrice' => $avgPrice,
                'itemCount' => $itemCount,
                'totalValue' => $avgPrice * $itemCount,
            ];
        }
        
        return $trends;
    }

    private function getPerformanceMetrics()
    {
        $totalProjects = Project::count();
        $completedProjects = Project::where('status', 'completed')->count();
        $onTimeProjects = Project::where('status', 'completed')
            ->whereColumn('actual_end_date', '<=', 'planned_end_date')
            ->count();
        $onBudgetProjects = Project::whereColumn('actual_cost', '<=', 'budget')->count();
        
        return [
            'completionRate' => $totalProjects > 0 ? ($completedProjects / $totalProjects) * 100 : 0,
            'onTimeRate' => $completedProjects > 0 ? ($onTimeProjects / $completedProjects) * 100 : 0,
            'onBudgetRate' => $totalProjects > 0 ? ($onBudgetProjects / $totalProjects) * 100 : 0,
            'totalProjects' => $totalProjects,
            'completedProjects' => $completedProjects,
            'onTimeProjects' => $onTimeProjects,
            'onBudgetProjects' => $onBudgetProjects,
        ];
    }
}
