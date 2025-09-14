@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">نظرة عامة على المشاريع</h1>
            <p class="mt-2 text-gray-600">مراقبة مشاريع البناء الجارية عبر جميع الفئات</p>
        </div>

        <!-- Filters -->
        <div class="bg-white shadow-lg rounded-lg card-hover mb-8">
            <div class="px-6 py-6">
                <form method="GET" action="{{ route('projects') }}" class="space-y-6">
                    <!-- Search Bar -->
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                               placeholder="البحث في المشاريع والأكواد والمواقع..."
                               class="block w-full pr-10 pl-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-base">
                    </div>

                    <!-- Filter Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Category Filter -->
                        <div>
                            <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">الفئة</label>
                            <select name="category" id="category" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 text-base">
                                <option value="">جميع الفئات</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">الحالة</label>
                            <select name="status" id="status" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 text-base">
                                <option value="">جميع الحالات</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                        @if($status === 'active') نشط
                                        @elseif($status === 'planning') قيد التخطيط
                                        @elseif($status === 'completed') مكتمل
                                        @elseif($status === 'on_hold') معلق
                                        @elseif($status === 'cancelled') ملغي
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Region Filter -->
                        <div>
                            <label for="region" class="block text-sm font-semibold text-gray-700 mb-2">المنطقة</label>
                            <select name="region" id="region" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 text-base">
                                <option value="">جميع المناطق</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region }}" {{ request('region') == $region ? 'selected' : '' }}>
                                        {{ $region }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- View Toggle -->
                        <div class="flex items-end">
                            <label class="block text-sm font-semibold text-gray-700 mb-2 w-full">عرض</label>
                            <div class="flex rounded-lg shadow-sm w-full">
                                <button type="button" id="list-view" class="relative inline-flex items-center justify-center px-4 py-2.5 rounded-r-lg border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:z-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 flex-1">
                                    قائمة
                                </button>
                                <button type="button" id="map-view" class="relative inline-flex items-center justify-center px-4 py-2.5 rounded-l-lg border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:z-10 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 flex-1">
                                    خريطة
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-center space-x-4">
                        <a href="{{ route('projects') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            مسح الفلاتر
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            تطبيق الفلاتر
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Summary -->
        <div class="mb-6">
            <p class="text-sm text-gray-600">
                Showing {{ $projects->firstItem() ?? 0 }} to {{ $projects->lastItem() ?? 0 }} 
                of {{ $projects->total() }} projects
            </p>
        </div>

        <!-- Projects Grid -->
        <div id="projects-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
            <div class="bg-white shadow-lg rounded-lg card-hover overflow-hidden">
                <!-- Project Header -->
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $project->name }}</h3>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                            {{ $project->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $project->status === 'planning' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $project->status === 'completed' ? 'bg-gray-100 text-gray-800' : '' }}
                            {{ $project->status === 'on_hold' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $project->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">{{ $project->project_code }}</p>
                </div>
                
                <!-- Project Details -->
                <div class="px-6 py-4 space-y-3">
                    <!-- Budget -->
                    <div class="text-center py-3 bg-gray-50 rounded-lg">
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($project->budget, 0) }} د.ل</div>
                        <div class="text-sm text-gray-500">الميزانية</div>
                    </div>
                    
                    <!-- Category -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">الفئة:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" 
                              style="background-color: {{ $project->category->color }}20; color: {{ $project->category->color }}">
                            {{ $project->category->name }}
                        </span>
                    </div>
                    
                    <!-- Location -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">الموقع:</span>
                        <span class="text-sm text-gray-900 truncate">{{ $project->location }}</span>
                    </div>
                    
                    <!-- Progress -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">التقدم:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $project->progress_percentage }}%</span>
                        </div>
                        <div class="bg-gray-200 rounded-full h-3">
                            <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" 
                                 style="width: {{ $project->progress_percentage }}%"></div>
                        </div>
                    </div>
                    
                    <!-- Contractor -->
                    @if($project->contractor)
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">المقاول:</span>
                            <span class="text-sm text-gray-900 truncate">{{ $project->contractor }}</span>
                        </div>
                    @endif
                    
                    <!-- Dates -->
                    @if($project->start_date || $project->planned_end_date)
                        <div class="pt-2 border-t border-gray-100">
                            <div class="text-xs text-gray-500 space-y-1">
                                @if($project->start_date)
                                    <div>تاريخ البداية: {{ $project->start_date->format('Y-m-d') }}</div>
                                @endif
                                @if($project->planned_end_date)
                                    <div>تاريخ الانتهاء: {{ $project->planned_end_date->format('Y-m-d') }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Map View (Placeholder) -->
        <div id="projects-map" class="hidden">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Map View</h3>
                        <p class="mt-1 text-sm text-gray-500">Interactive map view coming soon.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        @if($projects->hasPages())
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
        @endif
    </div>
</div>

<script>
// Simple view toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    const listViewBtn = document.getElementById('list-view');
    const mapViewBtn = document.getElementById('map-view');
    const projectsList = document.getElementById('projects-list');
    const projectsMap = document.getElementById('projects-map');

    listViewBtn.addEventListener('click', function() {
        listViewBtn.classList.add('bg-blue-50', 'border-blue-300', 'text-blue-700');
        listViewBtn.classList.remove('border-gray-300', 'text-gray-700');
        mapViewBtn.classList.remove('bg-blue-50', 'border-blue-300', 'text-blue-700');
        mapViewBtn.classList.add('border-gray-300', 'text-gray-700');
        projectsList.classList.remove('hidden');
        projectsMap.classList.add('hidden');
    });

    mapViewBtn.addEventListener('click', function() {
        mapViewBtn.classList.add('bg-blue-50', 'border-blue-300', 'text-blue-700');
        mapViewBtn.classList.remove('border-gray-300', 'text-gray-700');
        listViewBtn.classList.remove('bg-blue-50', 'border-blue-300', 'text-blue-700');
        listViewBtn.classList.add('border-gray-300', 'text-gray-700');
        projectsList.classList.add('hidden');
        projectsMap.classList.remove('hidden');
    });

    // Set initial state
    listViewBtn.click();
});
</script>
@endsection
