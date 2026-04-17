@extends('admin.layout')

@section('title', 'Dashboard')

@section('header_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-md p-4 sm:p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm">Total Courses</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $totalCourses }}</p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-book text-blue-600 text-lg sm:text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-4 sm:p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm">Active Courses</p>
                <p class="text-2xl sm:text-3xl font-bold text-green-600">{{ $activeCourses }}</p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-lg sm:text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-4 sm:p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm">Total Live Classes</p>
                <p class="text-2xl sm:text-3xl font-bold text-gray-800">{{ $totalClasses }}</p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-video text-purple-600 text-lg sm:text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-md p-4 sm:p-6 card-hover transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs sm:text-sm">Active Classes</p>
                <p class="text-2xl sm:text-3xl font-bold text-orange-600">{{ $activeClasses }}</p>
            </div>
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-orange-100 rounded-full flex items-center justify-center">
                <i class="fas fa-calendar-check text-orange-600 text-lg sm:text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Message -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 sm:p-8 text-white">
    <h2 class="text-xl sm:text-2xl font-bold mb-2">Welcome back, {{ Session::get('admin_name') }}!</h2>
    <p class="text-blue-100 text-sm sm:text-base">Manage your courses and live classes from this dashboard.</p>
</div>
@endsection