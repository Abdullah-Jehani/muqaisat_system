@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">التحليلات والرؤى</h1>
            <p class="mt-2 text-gray-600">إنتاج رؤى قابلة للتنفيذ من بيانات المشاريع وتحليل التكاليف</p>
        </div>

        <!-- Key Insights Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Most Expensive Projects -->
            <div class="bg-white shadow-lg rounded-lg card-hover">
                <div class="px-6 py-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">أعلى المشاريع في الميزانية</h3>
                    <div class="space-y-4">
                        @foreach($insights['mostExpensiveProjects'] as $project)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <div class="text-sm font-semibold text-gray-900">{{ $project->name }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ $project->project_code }} • {{ $project->category->name }}</div>
                            </div>
                            <div class="text-left">
                                <div class="text-lg font-bold text-blue-600">{{ number_format($project->budget, 0) }} د.ل</div>
                                <div class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Projects Over Budget -->
            <div class="bg-white shadow-lg rounded-lg card-hover">
                <div class="px-6 py-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">المشاريع التي تجاوزت الميزانية</h3>
                    <div class="space-y-4">
                        @forelse($insights['projectsOverBudget'] as $project)
                        <div class="flex items-center justify-between p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex-1">
                                <div class="text-sm font-semibold text-gray-900">{{ $project->name }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ $project->project_code }} • {{ $project->category->name }}</div>
                            </div>
                            <div class="text-left">
                                <div class="text-lg font-bold text-red-600">+{{ number_format($project->total_budget_variance, 1) }}%</div>
                                <div class="text-xs text-gray-500">تجاوز الميزانية</div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6">
                            <svg class="mx-auto h-8 w-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-600">لا توجد مشاريع تجاوزت الميزانية!</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Spending Analysis -->
        <div class="bg-white shadow-lg rounded-lg card-hover mb-8">
            <div class="px-6 py-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6">الإنفاق حسب الفئة</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($insights['categorySpending'] as $category)
                    @if($category->projects_sum_budget > 0)
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-center mb-3">
                            <div class="w-4 h-4 rounded-full ml-3" style="background-color: {{ $category->color }}"></div>
                            <h4 class="text-sm font-medium text-gray-900">{{ $category->name }}</h4>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">الميزانية:</span>
                                <span class="font-medium text-gray-900">{{ number_format($category->projects_sum_budget, 0) }} د.ل</span>
                            </div>
                            @if($category->projects_sum_actual_cost > 0)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">الفعلي:</span>
                                <span class="font-medium text-gray-900">{{ number_format($category->projects_sum_actual_cost, 0) }} د.ل</span>
                            </div>
                            @php
                                $variance = $category->projects_sum_budget > 0 
                                    ? (($category->projects_sum_actual_cost - $category->projects_sum_budget) / $category->projects_sum_budget) * 100 
                                    : 0;
                            @endphp
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">الانحراف:</span>
                                <span class="font-medium {{ $variance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format($variance, 1) }}%
                                </span>
                            </div>
                            @endif
                        </div>
                        <!-- Progress bar -->
                        @if($category->projects_sum_budget > 0)
                        <div class="mt-3">
                            @php
                                $progress = $category->projects_sum_actual_cost > 0 
                                    ? min(($category->projects_sum_actual_cost / $category->projects_sum_budget) * 100, 100)
                                    : 0;
                            @endphp
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="h-2 rounded-full transition-all duration-300" 
                                     style="width: {{ $progress }}%; background-color: {{ $category->color }}"></div>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">{{ number_format($progress, 1) }}% منفقة</div>
                        </div>
                        @endif
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Most Used Price Book Items -->
        <div class="bg-white shadow-lg rounded-lg card-hover mb-8">
            <div class="px-6 py-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6">أكثر عناصر دليل الأسعار استخداماً</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">العنصر</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الفئة</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">السعر الأساسي</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عدد الاستخدام</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">القيمة الإجمالية</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($insights['mostUsedPriceBookItems'] as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $item->code }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" 
                                          style="background-color: {{ $item->category->color }}20; color: {{ $item->category->color }}">
                                        {{ $item->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    {{ number_format($item->base_price, 2) }} د.ل
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $item->project_items_count }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    {{ number_format($item->base_price * $item->project_items_count, 0) }} د.ل
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                    لم يتم استخدام أي عناصر من دليل الأسعار في المشاريع بعد.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Risk Indicators -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Budget Risk -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-sm font-medium text-gray-900">Budget Risk</h4>
                            <p class="text-sm text-gray-500">Projects over budget</p>
                            <p class="text-2xl font-bold text-red-600">{{ $insights['projectsOverBudget']->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Risk -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-sm font-medium text-gray-900">Timeline Risk</h4>
                            <p class="text-sm text-gray-500">Projects on hold</p>
                            @php
                                $onHoldProjects = \App\Models\Project::where('status', 'on_hold')->count();
                            @endphp
                            <p class="text-2xl font-bold text-yellow-600">{{ $onHoldProjects }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resource Risk -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-sm font-medium text-gray-900">Active Projects</h4>
                            <p class="text-sm text-gray-500">Currently in progress</p>
                            @php
                                $activeProjects = \App\Models\Project::whereIn('status', ['planning', 'active'])->count();
                            @endphp
                            <p class="text-2xl font-bold text-blue-600">{{ $activeProjects }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Options -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Export Reports</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <button class="flex items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-gray-900">Project Summary</h4>
                            <p class="text-sm text-gray-500">Export all projects data</p>
                        </div>
                    </button>

                    <button class="flex items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-gray-900">Cost Analysis</h4>
                            <p class="text-sm text-gray-500">Budget vs actual costs</p>
                        </div>
                    </button>

                    <button class="flex items-center justify-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium text-gray-900">Category Report</h4>
                            <p class="text-sm text-gray-500">Spending by category</p>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
