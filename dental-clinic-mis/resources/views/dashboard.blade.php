@extends('layouts.app')

@section('title', __('dashboard.dashboard'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        <!-- Top Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-gray-500">
                <a href="{{ route('dashboard') }}" class="hover:text-clinic-600 transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    کور
                </a>
                <span>/</span>
                <span class="text-gray-900 font-medium flex items-center">
                    <img src="/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1" alt="Logo" class="w-4 h-4 mr-2 rounded">
                    ډیشبورډ
                </span>
            </nav>

            <!-- Search & Actions -->
            <div class="flex items-center space-x-4">
                <!-- Search -->
                <form method="GET" action="{{ route('search.index') }}" class="relative">
                    <input type="text" name="q" placeholder="لټون..." class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                    <button type="submit" class="absolute left-3 top-2.5">
                        <svg class="w-5 h-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>

                <!-- Notifications -->
                <a href="{{ route('notifications.index') }}" class="relative p-2 text-gray-600 hover:text-clinic-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h4l4 4v-4h4a2 2 0 002-2z"/>
                    </svg>
                    @php
                    try {
                        $unreadNotificationsCount = \App\Models\Notification::forUser(auth()->id())->unread()->count();
                    } catch (\Exception $e) {
                        $unreadNotificationsCount = 0;
                    }
                    @endphp
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">{{ $unreadNotificationsCount }}</span>
                </a>

            </div>
        </div>

        <!-- System Overview -->
        @if(auth()->user()->role !== 'patient')
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                    <span class="bg-clinic-100 p-2 rounded-lg mr-3">
                        <svg class="w-6 h-6 text-clinic-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </span>
                    سیسټم خلاصه
                </h2>
                <div class="flex items-center space-x-2 text-sm text-gray-500">
                    <span class="flex items-center">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                        فعال
                    </span>
                    <span>•</span>
                    <span>{{ now()->format('l, F j, Y') }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="text-center p-4 bg-clinic-50 rounded-lg">
                    <div class="text-2xl font-bold text-clinic-600">{{ $totalPatients ?? 0 }}</div>
                    <div class="text-sm text-gray-600">ټول مریضان</div>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600">{{ $todayAppointments ?? 0 }}</div>
                    <div class="text-sm text-gray-600">نن اپواینټمنټونه</div>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <div class="text-2xl font-bold text-green-600">AFN {{ number_format($todayRevenue ?? 0) }}</div>
                    <div class="text-sm text-gray-600">نن عاید</div>
                </div>
                <div class="text-center p-4 bg-yellow-50 rounded-lg">
                    <div class="text-2xl font-bold text-yellow-600">{{ $pendingBills ?? 0 }}</div>
                    <div class="text-sm text-gray-600">پاتې بلونه</div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Patients -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-clinic-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div class="bg-clinic-100 p-3 rounded-full">
                        <span class="text-2xl">👥</span>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium uppercase tracking-wide">ټول مریضان</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalPatients ?? 0 }}</p>
                        <p class="text-gray-500 text-xs mt-1">تر اوسه راجستر شوي</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-clinic-500 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Appointments -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div class="bg-blue-100 p-3 rounded-full">
                        <span class="text-2xl">📅</span>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium uppercase tracking-wide">نن اپواینټمنټونه</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $todayAppointments ?? 0 }}</p>
                        <p class="text-gray-500 text-xs mt-1">نن ورځ ټاکل شوي</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $todayAppointments > 0 ? min(($todayAppointments / 10) * 100, 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Bills -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div class="bg-red-100 p-3 rounded-full">
                        <span class="text-2xl">💳</span>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium uppercase tracking-wide">پاتې بلونه</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">AFN {{ number_format($pendingBills ?? 0) }}</p>
                        <p class="text-gray-500 text-xs mt-1">تر اوسه نه دي ورکړل شوي</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full" style="width: {{ $pendingBills > 0 ? min(($pendingBills / 1000) * 100, 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Revenue -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div class="bg-green-100 p-3 rounded-full">
                        <span class="text-2xl">💰</span>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium uppercase tracking-wide">نن عاید</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">AFN {{ number_format($todayRevenue ?? 0) }}</p>
                        <p class="text-gray-500 text-xs mt-1">نن ورځ ترلاسه شوی</p>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="flex items-center">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $todayRevenue > 0 ? min(($todayRevenue / 1000) * 100, 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Reports -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div class="bg-purple-100 p-3 rounded-full">
                        <span class="text-2xl">📊</span>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium uppercase tracking-wide">راپورونه</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">📊</p>
                        <p class="text-gray-500 text-xs mt-1">د سیسټم راپورونه</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('reports.index') }}" class="block w-full bg-purple-500 text-white text-center py-2 rounded-lg hover:bg-purple-600 transition-colors">
                        لیدل
                    </a>
                </div>
            </div>

            <!-- Inventory -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div class="bg-orange-100 p-3 rounded-full">
                        <span class="text-2xl">📦</span>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium uppercase tracking-wide">انوینټري</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">📦</p>
                        <p class="text-gray-500 text-xs mt-1">د توکو مدیریت</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('inventory.index') }}" class="block w-full bg-orange-500 text-white text-center py-2 rounded-lg hover:bg-orange-600 transition-colors">
                        لیدل
                    </a>
                </div>
            </div>

            <!-- Billing -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-teal-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div class="bg-teal-100 p-3 rounded-full">
                        <span class="text-2xl">💳</span>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium uppercase tracking-wide">بلینګ</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">💳</p>
                        <p class="text-gray-500 text-xs mt-1">د بلونو مدیریت</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('billing.create') }}" class="block w-full bg-teal-500 text-white text-center py-2 rounded-lg hover:bg-teal-600 transition-colors">
                        نوی بل
                    </a>
                </div>
            </div>
        </div>

        <!-- Doctor Dashboard (if applicable) -->
        @if($user && $user->role === 'doctor')
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <span class="bg-clinic-100 p-2 rounded-lg mr-3">
                        <svg class="w-6 h-6 text-clinic-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    {{ __('dashboard.doctor_dashboard') ?? 'د ډاکټر ډیشبورډ' }}
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-clinic-50 to-clinic-100 p-6 rounded-lg border border-clinic-200">
                        <div class="flex items-center justify-between">
                            <div class="bg-clinic-200 p-3 rounded-full">
                                <span class="text-2xl">📅</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-clinic-800">{{ __('dashboard.your_today_appointments') }}</h3>
                                <p class="text-3xl font-bold text-clinic-600 mt-2">{{ $myAppointmentsToday ?? 0 }}</p>
                                <p class="text-sm text-gray-600 mt-1">{{ __('dashboard.patients_with_you_today') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-lg border border-green-200">
                        <div class="flex items-center justify-between">
                            <div class="bg-green-200 p-3 rounded-full">
                                <span class="text-2xl">👥</span>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-green-800">{{ __('dashboard.your_total_patients') }}</h3>
                                <p class="text-3xl font-bold text-green-600 mt-2">{{ $myPatients ?? 0 }}</p>
                                <p class="text-sm text-gray-600 mt-1">{{ __('dashboard.treated_so_far') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Recent Activities & Alerts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Recent Activities -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <span class="bg-blue-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    وروستي فعالیتونه
                </h3>
                <div class="space-y-3">
                    @forelse($recentActivities ?? [] as $activity)
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <div class="bg-blue-100 p-2 rounded-full mr-3">
                                <span class="text-sm">{{ $activity['icon'] }}</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $activity['action'] }}</p>
                                <p class="text-xs text-gray-500">{{ $activity['created_at']->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <div class="text-gray-400 mb-2">
                                <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500">هيڅ فعالیت نشته</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- System Alerts -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <span class="bg-yellow-100 p-2 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </span>
                    سیسټم خبرتیاوې
                </h3>
                <div class="space-y-3">
                    <div class="flex items-start p-3 bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg">
                        <div class="bg-yellow-100 p-1 rounded-full mr-3 mt-0.5">
                            <span class="text-xs">⚠️</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-yellow-800">کم سټاک خبرتیاوی</p>
                            <p class="text-xs text-yellow-700">5 توکي کم سټاک دي</p>
                        </div>
                    </div>
                    <div class="flex items-start p-3 bg-blue-50 border-l-4 border-blue-400 rounded-r-lg">
                        <div class="bg-blue-100 p-1 rounded-full mr-3 mt-0.5">
                            <span class="text-xs">📅</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-blue-800">وروستي اپواینټمنټونه</p>
                            <p class="text-xs text-blue-700">3 اپواینټمنټونه نن دي</p>
                        </div>
                    </div>
                    <div class="flex items-start p-3 bg-green-50 border-l-4 border-green-400 rounded-r-lg">
                        <div class="bg-green-100 p-1 rounded-full mr-3 mt-0.5">
                            <span class="text-xs">✅</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-green-800">سیسټم سالم دی</p>
                            <p class="text-xs text-green-700">ټول خدمات فعال دي</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Performance Metrics -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="bg-purple-100 p-2 rounded-lg mr-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </span>
                فعالیت شاخصونه
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="relative">
                        <svg class="w-24 h-24 mx-auto" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                  fill="none" stroke="#E5E7EB" stroke-width="2"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                  fill="none" stroke="#4361EE" stroke-width="2" stroke-dasharray="{{ $performanceMetrics['patient_satisfaction'] }}, 100"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-2xl font-bold text-clinic-600">{{ $performanceMetrics['patient_satisfaction'] }}%</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mt-4">مریض رضایت</h3>
                    <p class="text-sm text-gray-600">د مریضانو نظرونه</p>
                </div>

                <div class="text-center">
                    <div class="relative">
                        <svg class="w-24 h-24 mx-auto" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                  fill="none" stroke="#E5E7EB" stroke-width="2"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                  fill="none" stroke="#10B981" stroke-width="2" stroke-dasharray="{{ $performanceMetrics['appointment_accuracy'] }}, 100"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-2xl font-bold text-green-600">{{ $performanceMetrics['appointment_accuracy'] }}%</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mt-4">اپواینټمنټ دقت</h3>
                    <p class="text-sm text-gray-600">د وخت په مطابقت</p>
                </div>

                <div class="text-center">
                    <div class="relative">
                        <svg class="w-24 h-24 mx-auto" viewBox="0 0 36 36">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                  fill="none" stroke="#E5E7EB" stroke-width="2"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                  fill="none" stroke="#F59E0B" stroke-width="2" stroke-dasharray="{{ $performanceMetrics['treatment_completion'] }}, 100"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-2xl font-bold text-yellow-600">{{ $performanceMetrics['treatment_completion'] }}%</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mt-4">ټریټمنټ بشپړتیا</h3>
                    <p class="text-sm text-gray-600">د پلان شویو ټریټمنټونو</p>
                </div>
            </div>
        </div>

        @endif

        <!-- Footer -->
        <div class="text-center">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl shadow-lg p-8 border border-gray-200">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="flex items-center mb-4 md:mb-0">
                        <img src="/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1" alt="Logo" class="w-8 h-8 mr-3 rounded-full object-cover">
                        <div class="text-left">
                            <h3 class="text-lg font-bold text-gray-900">د ډنټل کلینیک MIS</h3>
                            <p class="text-sm text-gray-600">ستاسو کلینیک په ښه توګه اداره کیږي ✨</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-6 text-sm text-gray-500">
                        <span>ورژن 1.0</span>
                        <span>•</span>
                        <span>{{ now()->format('Y') }}</span>
                        <span>•</span>
                        <span>دریافت {{ now()->format('M j, Y') }}</span>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <p class="text-gray-600 text-sm">د ډنټل کلینیک MIS - ستاسو کلینیک په ښه توګه اداره کیږي ✨</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection