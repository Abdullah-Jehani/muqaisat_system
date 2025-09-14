@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">استيراد البيانات</h1>
            <p class="mt-2 text-gray-600">استيراد البيانات من ملفات CSV و Excel</p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <!-- Import Form -->
        <div class="bg-white shadow-lg rounded-lg card-hover">
            <div class="px-6 py-8">
                <h3 class="text-xl font-bold text-gray-900 mb-8">رفع ملف البيانات</h3>
                
                <form action="{{ route('import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <!-- File Type Selection -->
                    <div>
                        <label class="block text-lg font-semibold text-gray-900 mb-6">اختر نوع البيانات</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="type" value="categories" class="sr-only peer" checked>
                                <div class="p-6 border-2 border-gray-200 rounded-xl peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-gray-300 transition-colors">
                                    <div class="text-center">
                                        <div class="w-12 h-12 mx-auto mb-3 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-900">الفئات</h3>
                                        <p class="text-sm text-gray-500 mt-1">استيراد فئات المشاريع</p>
                                    </div>
                                </div>
                            </label>
                            
                            <label class="relative cursor-pointer">
                                <input type="radio" name="type" value="price_book" class="sr-only peer">
                                <div class="p-6 border-2 border-gray-200 rounded-xl peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-gray-300 transition-colors">
                                    <div class="text-center">
                                        <div class="w-12 h-12 mx-auto mb-3 bg-green-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-900">دليل الأسعار</h3>
                                        <p class="text-sm text-gray-500 mt-1">استيراد عناصر دليل الأسعار</p>
                                    </div>
                                </div>
                            </label>
                            
                            <label class="relative cursor-pointer">
                                <input type="radio" name="type" value="projects" class="sr-only peer">
                                <div class="p-6 border-2 border-gray-200 rounded-xl peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-gray-300 transition-colors">
                                    <div class="text-center">
                                        <div class="w-12 h-12 mx-auto mb-3 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-900">المشاريع</h3>
                                        <p class="text-sm text-gray-500 mt-1">استيراد بيانات المشاريع</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- File Upload -->
                    <div>
                        <label for="file" class="block text-lg font-semibold text-gray-900 mb-4">رفع ملف البيانات</label>
                        <div class="mt-1 flex justify-center px-8 pt-8 pb-8 border-2 border-dashed border-gray-300 rounded-xl hover:border-blue-400 transition-colors bg-gray-50 hover:bg-blue-50">
                            <div class="space-y-3 text-center">
                                <svg class="mx-auto h-16 w-16 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-base text-gray-600 justify-center">
                                    <label for="file" class="relative cursor-pointer bg-white rounded-lg font-semibold text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500 px-4 py-2 border border-blue-300">
                                        <span>اختر ملف</span>
                                        <input id="file" name="file" type="file" class="sr-only" accept=".csv,.xlsx,.xls" required>
                                    </label>
                                    <p class="mr-2 flex items-center">أو اسحب وأفلت</p>
                                </div>
                                <p class="text-sm text-gray-500">يدعم ملفات CSV و Excel (.csv, .xlsx, .xls)</p>
                            </div>
                        </div>
                        @error('file')
                            <p class="mt-2 text-sm text-red-600 bg-red-50 p-3 rounded-lg">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-center">
                        <button type="submit" class="inline-flex items-center px-8 py-4 border border-transparent rounded-xl shadow-lg text-lg font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                            </svg>
                            بدء الاستيراد
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Format Guidelines -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Categories Format -->
            <div class="bg-white shadow-lg rounded-lg card-hover">
                <div class="px-6 py-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center ml-3">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">تنسيق الفئات</h3>
                    </div>
                    <div class="text-sm text-gray-600">
                        <p class="mb-3 font-semibold text-gray-800">الأعمدة المطلوبة:</p>
                        <ul class="space-y-2">
                            <li class="flex items-center"><span class="w-2 h-2 bg-blue-500 rounded-full ml-2"></span>الاسم</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-blue-500 rounded-full ml-2"></span>الوصف</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-gray-400 rounded-full ml-2"></span>اللون (اختياري)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Price Book Format -->
            <div class="bg-white shadow-lg rounded-lg card-hover">
                <div class="px-6 py-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center ml-3">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">تنسيق دليل الأسعار</h3>
                    </div>
                    <div class="text-sm text-gray-600">
                        <p class="mb-3 font-semibold text-gray-800">الأعمدة المطلوبة:</p>
                        <ul class="space-y-2">
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>اسم الفئة</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>كود العنصر</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>اسم العنصر</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>الوصف</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>الوحدة</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>السعر الأساسي</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>تكلفة العمالة</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>تكلفة المواد</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-green-500 rounded-full ml-2"></span>تكلفة المعدات</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Projects Format -->
            <div class="bg-white shadow-lg rounded-lg card-hover">
                <div class="px-6 py-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center ml-3">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">تنسيق المشاريع</h3>
                    </div>
                    <div class="text-sm text-gray-600">
                        <p class="mb-3 font-semibold text-gray-800">الأعمدة المطلوبة:</p>
                        <ul class="space-y-2">
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>اسم المشروع</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>الوصف</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>كود المشروع</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>الحالة</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>اسم الفئة</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>الموقع</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>المنطقة</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>الميزانية</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>التكلفة الفعلية</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>نسبة التقدم</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>المقاول</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>الاستشاري</li>
                            <li class="flex items-center"><span class="w-2 h-2 bg-purple-500 rounded-full ml-2"></span>الوزارة</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sample Files -->
        <div class="mt-8">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">ملفات نموذجية</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex-shrink-0">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="mr-3">
                                <h4 class="text-sm font-medium text-gray-900">نموذج الفئات</h4>
                                <p class="text-sm text-gray-500">تحميل ملف CSV نموذجي</p>
                            </div>
                        </a>

                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex-shrink-0">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <div class="mr-3">
                                <h4 class="text-sm font-medium text-gray-900">نموذج دليل الأسعار</h4>
                                <p class="text-sm text-gray-500">تحميل ملف CSV نموذجي</p>
                            </div>
                        </a>

                        <a href="#" class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex-shrink-0">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <div class="mr-3">
                                <h4 class="text-sm font-medium text-gray-900">نموذج المشاريع</h4>
                                <p class="text-sm text-gray-500">تحميل ملف CSV نموذجي</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
