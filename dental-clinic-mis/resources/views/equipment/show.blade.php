@extends('layouts.app')

@section('title', 'Equipment Details')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $equipment->name }}</h1>
                    <p class="mt-2 text-gray-600">د سامان تفصیلي معلومات</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('equipments.edit', $equipment) }}"
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        سمول
                    </a>
                    <a href="{{ route('equipments.index') }}"
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        شاته
                    </a>
                </div>
            </div>
        </div>

        <!-- Equipment Details -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-gray-900">معلومات</h2>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $equipment->status_color }}-100 text-{{ $equipment->status_color }}-800">
                        {{ $equipment->status_label }}
                    </span>
                </div>
            </div>

            <div class="px-8 py-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ID</dt>
                        <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $equipment->id }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">نوم</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">کټګوري</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->category_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ماډل/برانډ</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->model }} @if($equipment->brand) / {{ $equipment->brand }} @endif</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">سریال نمبر</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->serial_number ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د خریداري نېټه</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->purchase_date ? $equipment->purchase_date->format('Y-m-d') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د خریداري قیمت</dt>
                        <dd class="mt-1 text-sm text-gray-900">${{ number_format($equipment->purchase_cost, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د عرضه کوونکي نوم</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->supplier_name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د ضمانت موده</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->warranty_period_months ? $equipment->warranty_period_months . ' میاشتې' : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د ضمانت ختمېدو نېټه</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->warranty_expiry_date ? $equipment->warranty_expiry_date->format('Y-m-d') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د ضمانت حالت</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->warranty_status }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د ساتنې شیډول</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->maintenance_schedule ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د وروستي ساتنې نېټه</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->last_maintenance_date ? $equipment->last_maintenance_date->format('Y-m-d') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د بل ساتنې نېټه</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->next_maintenance_date ? $equipment->next_maintenance_date->format('Y-m-d') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ځای</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->location ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">مسؤل شخص</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->responsible_person ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">عمر (میاشتې)</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $equipment->age_in_months }} میاشتې</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د بل ساتنې پورې ورځې</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($equipment->days_until_maintenance !== null)
                                @if($equipment->days_until_maintenance > 0)
                                    {{ $equipment->days_until_maintenance }} ورځې
                                @elseif($equipment->days_until_maintenance == 0)
                                    نن
                                @else
                                    {{ abs($equipment->days_until_maintenance) }} ورځې تېرې شوې
                                @endif
                            @else
                                -
                            @endif
                        </dd>
                    </div>
                </dl>

                @if($equipment->notes)
                    <div class="mt-8">
                        <dt class="text-sm font-medium text-gray-500">یادښتونه</dt>
                        <dd class="mt-1 text-sm text-gray-900 bg-gray-50 p-4 rounded-lg">{{ $equipment->notes }}</dd>
                    </div>
                @endif
            </div>
        </div>

        <!-- Maintenance History -->
        @if($equipment->maintenanceRecords->count() > 0)
            <div class="mt-8 bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">د ساتنې تاریخ</h2>
                </div>
                <div class="px-8 py-6">
                    <div class="space-y-4">
                        @foreach($equipment->maintenanceRecords as $maintenance)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-900">{{ $maintenance->maintenance_type }}</h3>
                                        <p class="text-sm text-gray-600">{{ $maintenance->description }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $maintenance->maintenance_date->format('Y-m-d') }}</p>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $maintenance->technician_name ?? 'Unknown' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection