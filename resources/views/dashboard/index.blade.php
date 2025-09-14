@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">لوحة تحكم البناء والبنية التحتية</h1>
            <p class="mt-2 text-gray-600">مراقبة المشاريع الجارية وتحليل التكاليف وإنتاج رؤى</p>
        </div>

        <!-- Chart Data for JavaScript -->
        <script>
            window.projectStatusData = [
                {{ $chartData['projectStatus']['active'] }},
                {{ $chartData['projectStatus']['planning'] }},
                {{ $chartData['projectStatus']['completed'] }},
                {{ $chartData['projectStatus']['on_hold'] }},
                {{ $chartData['projectStatus']['cancelled'] }}
            ];
            
            window.categoryLabels = {!! $chartData['categorySpending']->pluck('name')->toJson() !!};
            window.budgetData = {!! $chartData['categorySpending']->pluck('budget')->toJson() !!};
            window.actualCostData = {!! $chartData['categorySpending']->pluck('actual')->toJson() !!};
            
            window.projectNames = {!! $chartData['projectProgress']->pluck('name')->toJson() !!};
            window.progressData = {!! $chartData['projectProgress']->pluck('progress')->toJson() !!};
            
            // Additional chart data
            window.monthlyData = {!! json_encode($chartData['monthlySpending']) !!};
            window.regionalData = {!! $chartData['regionalDistribution']->toJson() !!};
            window.costTrendsData = {!! json_encode($chartData['costTrends']) !!};
            window.performanceData = {!! json_encode($chartData['performanceMetrics']) !!};
        </script>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="metric-card-blue overflow-hidden shadow-lg rounded-lg card-hover">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 metric-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium metric-label truncate">إجمالي المشاريع</dt>
                                <dd class="text-2xl font-bold metric-value">{{ number_format($stats['totalProjects']) }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="metric-card-green overflow-hidden shadow-lg rounded-lg card-hover">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 metric-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium metric-label truncate">المشاريع النشطة</dt>
                                <dd class="text-2xl font-bold metric-value">{{ number_format($stats['activeProjects']) }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="metric-card-orange overflow-hidden shadow-lg rounded-lg card-hover">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-orange-50 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 metric-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium metric-label truncate">إجمالي الميزانية</dt>
                                <dd class="text-2xl font-bold metric-value">{{ number_format($stats['totalBudget'], 0) }} د.ل</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="metric-card-purple overflow-hidden shadow-lg rounded-lg card-hover">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 metric-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium metric-label truncate">انحراف الميزانية</dt>
                                <dd class="text-2xl font-bold metric-value">
                                    {{ number_format($stats['budgetVariance'], 1) }}%
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Project Status Chart -->
            <div class="bg-white shadow-xl rounded-2xl card-hover">
                <div class="px-6 py-6 sm:p-8">
                    <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6">توزيع حالة المشاريع</h3>
                    <div class="h-64">
                        <canvas id="projectStatusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Budget vs Actual Chart -->
            <div class="bg-white shadow-xl rounded-2xl card-hover">
                <div class="px-6 py-6 sm:p-8">
                    <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6">الميزانية مقابل التكلفة الفعلية</h3>
                    <div class="h-64">
                        <canvas id="budgetChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second Row Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Monthly Spending Chart -->
            <div class="bg-white shadow-xl rounded-2xl card-hover">
                <div class="px-6 py-6 sm:p-8">
                    <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6">الإنفاق الشهري</h3>
                    <div class="h-64">
                        <canvas id="monthlySpendingChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Regional Distribution Chart -->
            <div class="bg-white shadow-xl rounded-2xl card-hover">
                <div class="px-6 py-6 sm:p-8">
                    <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6">التوزيع الجغرافي للمشاريع</h3>
                    <div class="h-64">
                        <canvas id="regionalChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Third Row Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Progress Chart -->
            <div class="bg-white shadow-xl rounded-2xl card-hover">
                <div class="px-6 py-6 sm:p-8">
                    <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6">تقدم المشاريع</h3>
                    <div class="h-64">
                        <canvas id="progressChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics Chart -->
            <div class="bg-white shadow-xl rounded-2xl card-hover">
                <div class="px-6 py-6 sm:p-8">
                    <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6">مؤشرات الأداء</h3>
                    <div class="h-64">
                        <canvas id="performanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Projects by Category -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow-xl rounded-2xl card-hover">
                    <div class="px-6 py-6 sm:p-8">
                        <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6">المشاريع حسب الفئة</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($projectsByCategory as $category)
                            <div class="border rounded-lg p-4 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-4 h-4 rounded-full ml-3" style="background-color: {{ $category->color }}"></div>
                                        <span class="font-medium text-gray-900">{{ $category->name }}</span>
                                    </div>
                                    <span class="text-2xl font-bold text-gray-900">{{ $category->projects_count }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Status Overview -->
            <div>
                <div class="bg-white shadow-xl rounded-2xl card-hover">
                    <div class="px-6 py-6 sm:p-8">
                        <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6">حالة المشاريع</h3>
                        <div class="space-y-3">
                            @foreach(['active', 'planning', 'completed', 'on_hold', 'cancelled'] as $status)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full ml-3 
                                        {{ $status === 'active' ? 'bg-green-500' : '' }}
                                        {{ $status === 'planning' ? 'bg-blue-500' : '' }}
                                        {{ $status === 'completed' ? 'bg-gray-500' : '' }}
                                        {{ $status === 'on_hold' ? 'bg-yellow-500' : '' }}
                                        {{ $status === 'cancelled' ? 'bg-red-500' : '' }}">
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">
                                        @if($status === 'active') نشط
                                        @elseif($status === 'planning') قيد التخطيط
                                        @elseif($status === 'completed') مكتمل
                                        @elseif($status === 'on_hold') معلق
                                        @elseif($status === 'cancelled') ملغي
                                        @endif
                                    </span>
                                </div>
                                <span class="text-sm font-bold text-gray-900">{{ $projectsByStatus[$status]->count ?? 0 }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Projects -->
        <div class="mt-8">
            <div class="bg-white shadow-lg rounded-lg card-hover">
                <div class="px-6 py-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">المشاريع الحديثة</h3>
                        <a href="{{ route('projects') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">عرض جميع المشاريع ←</a>
                    </div>
                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">المشروع</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الفئة</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الحالة</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">الميزانية</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">التقدم</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($recentProjects as $project)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $project->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $project->project_code }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" style="background-color: {{ $project->category->color }}20; color: {{ $project->category->color }}">
                                            {{ $project->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $project->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $project->status === 'planning' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $project->status === 'completed' ? 'bg-gray-100 text-gray-800' : '' }}
                                            {{ $project->status === 'on_hold' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $project->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                            @if($project->status === 'active') نشط
                                            @elseif($project->status === 'planning') قيد التخطيط
                                            @elseif($project->status === 'completed') مكتمل
                                            @elseif($project->status === 'on_hold') معلق
                                            @elseif($project->status === 'cancelled') ملغي
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                        {{ number_format($project->budget, 0) }} د.ل
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 ml-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $project->progress_percentage }}%"></div>
                                            </div>
                                            <span class="text-sm text-gray-600">{{ $project->progress_percentage }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('projects') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-900">Browse Projects</h4>
                                <p class="text-sm text-gray-500">View all construction projects</p>
                            </div>
                        </a>

                        <a href="{{ route('price-book') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-900">Price Book</h4>
                                <p class="text-sm text-gray-500">Explore construction items & rates</p>
                            </div>
                        </a>

                        <a href="{{ route('insights') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-900">Analytics</h4>
                                <p class="text-sm text-gray-500">View insights & reports</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
