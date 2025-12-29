@extends('layouts.app')

@section('title', __('Doctor Salary Details'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $salary->doctor->user->name }} - Salary Details</h1>
                    <p class="mt-2 text-gray-600">{{ $salary->doctor->doctor_id }}</p>
                </div>
                <div class="flex gap-2">
                    @can('update', $salary)
                    <a href="{{ route('salaries.edit', $salary) }}"
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Edit Salary
                    </a>
                    @endcan
                    <a href="{{ route('salaries.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Back to Salaries
                    </a>
                </div>
            </div>
        </div>

        <!-- Salary Overview Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1m5.196 0c.678 1.402.678 2.598 0 4M12 19v1"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-xl font-bold text-gray-900">{{ ucfirst(str_replace('_', ' ', $salary->salary_type)) }} Salary</h2>
                        <p class="text-gray-600">
                            @if($salary->base_salary)
                                Base salary: ${{ number_format($salary->base_salary, 2) }}
                            @else
                                Commission-based salary
                            @endif
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900">{{ $salary->working_days_per_week }} days</div>
                    <div class="text-sm text-gray-600">Working Days/Week</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Salary Configuration -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Salary Configuration
                </h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M7 12l3-3 3 3 4-4"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Salary Type</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $salary->salary_type)) }}</span>
                            </div>
                        </div>

                        @if($salary->base_salary)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Base Salary</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">${{ number_format($salary->base_salary, 2) }}</span>
                            </div>
                        </div>
                        @endif

                        @if($salary->commission_percentage)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Commission</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $salary->commission_percentage }}%</span>
                            </div>
                        </div>
                        @endif

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-indigo-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Working Days/Week</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $salary->working_days_per_week }}</span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Daily Hours</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $salary->daily_working_hours }}</span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Overtime Rate</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $salary->overtime_rate }}x</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contract Details -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Contract Details
                </h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Start Date</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">
                                    {{ $salary->contract_start_date ? $salary->contract_start_date->format('M j, Y') : 'Not set' }}
                                </span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">End Date</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">
                                    {{ $salary->contract_end_date ? $salary->contract_end_date->format('M j, Y') : 'Not set' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Procedure Earnings -->
        @if($salary->procedures->count() > 0)
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">Procedure Earnings</h2>
                <a href="{{ route('salaries.procedures', $salary) }}"
                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                    Manage Procedures
                </a>
            </div>
            <div class="space-y-3">
                @foreach($salary->procedures as $procedure)
                <div class="flex justify-between items-center p-3 border border-gray-200 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">{{ $procedure->procedure_name }}</p>
                        <p class="text-sm text-gray-600">Price: ${{ number_format($procedure->price, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium text-gray-900">
                            @if($procedure->share_type === 'percentage')
                                {{ $procedure->doctor_share }}% of revenue
                            @else
                                ${{ number_format($procedure->doctor_share, 2) }} per procedure
                            @endif
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Calculations -->
        @if($salary->calculations->count() > 0)
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">Recent Salary Calculations</h2>
                <a href="{{ route('salary-reports.doctor', $salary->doctor) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                    View All Calculations
                </a>
            </div>
            <div class="space-y-3">
                @foreach($salary->calculations->take(5) as $calculation)
                <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">{{ $calculation->month->format('F Y') }}</p>
                        <p class="text-sm text-gray-600">Net Salary: ${{ number_format($calculation->net_salary, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($calculation->locked) bg-green-100 text-green-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ $calculation->locked ? 'Approved' : 'Pending' }}
                        </span>
                        @if($calculation->payments->count() > 0)
                        <p class="text-xs text-gray-500 mt-1">{{ $calculation->payments->where('status', 'paid')->count() }}/{{ $calculation->payments->count() }} paid</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Bonuses & Deductions -->
        @if($salary->bonusesDeductions->count() > 0)
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Bonuses & Deductions</h2>
            <div class="space-y-3">
                @foreach($salary->bonusesDeductions->take(10) as $item)
                <div class="flex justify-between items-center p-3 border border-gray-200 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $item->category)) }}</p>
                        <p class="text-sm text-gray-600">{{ $item->description }}</p>
                        <p class="text-xs text-gray-500">{{ $item->date->format('M j, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="font-medium {{ $item->type === 'bonus' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $item->type === 'bonus' ? '+' : '-' }}${{ number_format($item->amount, 2) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection