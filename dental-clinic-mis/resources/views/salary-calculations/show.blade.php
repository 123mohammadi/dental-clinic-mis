@extends('layouts.app')

@section('title', __('salary-calculations.title'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $calculation->doctorSalary->doctor->user->name }} - {{ $calculation->month->format('F Y') }}</h1>
                    <p class="mt-2 text-gray-600">{{ $calculation->doctorSalary->doctor->doctor_id }}</p>
                </div>
                <div class="flex gap-2">
                    @can('update', $calculation)
                        @if(!$calculation->locked)
                            <a href="{{ route('salary-calculations.edit', $calculation) }}"
                               class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                                {{ __('salary-calculations.edit_calculation') }}
                            </a>
                            <form method="POST" action="{{ route('salary-calculations.recalculate', $calculation) }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200"
                                        onclick="return confirm('Are you sure you want to recalculate this salary?')">
                                    {{ __('salary-calculations.recalculate') }}
                                </button>
                            </form>
                        @endif
                    @endcan
                    @can('approve', $calculation)
                        @if(!$calculation->locked)
                            <form method="POST" action="{{ route('salary-calculations.approve', $calculation) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200"
                                        onclick="return confirm('{{ __('salary-calculations.confirm_approve') }}')">
                                    {{ __('salary-calculations.approve') }}
                                </button>
                            </form>
                        @endif
                    @endcan
                    <a href="{{ route('salary-calculations.payslip', $calculation) }}"
                       class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        {{ __('salary-calculations.download_payslip') }}
                    </a>
                    <a href="{{ route('salary-calculations.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        {{ __('salary-calculations.back_to_calculations') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Status Banner -->
        @if($calculation->locked)
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-green-800">{{ __('salary-calculations.approved_calculation') }}</h3>
                        <p class="text-sm text-green-700">
                            {{ __('salary-calculations.approved_by', ['name' => $calculation->approvedBy->name ?? 'Unknown', 'date' => $calculation->approved_at->format('M j, Y \a\t g:i A')]) }}
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-yellow-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-yellow-800">{{ __('salary-calculations.pending_approval') }}</h3>
                        <p class="text-sm text-yellow-700">{{ __('salary-calculations.pending_approval_description') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Salary Summary Card -->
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
                        <h2 class="text-xl font-bold text-gray-900">{{ __('salary-calculations.net_salary') }}: ${{ number_format($calculation->net_salary, 2) }}</h2>
                        <p class="text-gray-600">{{ __('salary-calculations.for_month', ['month' => $calculation->month->format('F Y')]) }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900">{{ $calculation->month->format('M Y') }}</div>
                    <div class="text-sm text-gray-600">{{ __('salary-calculations.calculation_period') }}</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Earnings Breakdown -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                    </svg>
                    {{ __('salary-calculations.earnings_breakdown') }}
                </h2>
                <div class="space-y-4">
                    <div class="bg-green-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600">{{ __('salary-calculations.base_salary_earned') }}</span>
                            </div>
                            <span class="text-sm font-semibold text-green-600">${{ number_format($calculation->base_salary_earned, 2) }}</span>
                        </div>
                    </div>

                    <div class="bg-blue-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600">{{ __('salary-calculations.procedure_earnings') }}</span>
                            </div>
                            <span class="text-sm font-semibold text-blue-600">${{ number_format($calculation->procedure_earnings, 2) }}</span>
                        </div>
                    </div>

                    <div class="bg-purple-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600">{{ __('salary-calculations.bonuses') }}</span>
                            </div>
                            <span class="text-sm font-semibold text-purple-600">${{ number_format($calculation->bonuses, 2) }}</span>
                        </div>
                    </div>

                    <div class="bg-orange-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600">{{ __('salary-calculations.overtime_earnings') }}</span>
                            </div>
                            <span class="text-sm font-semibold text-orange-600">${{ number_format($calculation->overtime_earnings, 2) }}</span>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-gray-900">{{ __('salary-calculations.total_earnings') }}</span>
                            <span class="text-lg font-bold text-green-600">${{ number_format($calculation->total_earnings, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deductions Breakdown -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    {{ __('salary-calculations.deductions_breakdown') }}
                </h2>
                <div class="space-y-4">
                    <div class="bg-red-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600">{{ __('salary-calculations.general_deductions') }}</span>
                            </div>
                            <span class="text-sm font-semibold text-red-600">${{ number_format($calculation->deductions, 2) }}</span>
                        </div>
                    </div>

                    <div class="bg-red-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600">{{ __('salary-calculations.attendance_deductions') }}</span>
                            </div>
                            <span class="text-sm font-semibold text-red-600">${{ number_format($calculation->attendance_deductions, 2) }}</span>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-gray-900">{{ __('salary-calculations.total_deductions') }}</span>
                            <span class="text-lg font-bold text-red-600">${{ number_format($calculation->deductions + $calculation->attendance_deductions, 2) }}</span>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xl font-bold text-gray-900">{{ __('salary-calculations.net_salary') }}</span>
                            <span class="text-xl font-bold text-green-600">${{ number_format($calculation->net_salary, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calculation Details -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('salary-calculations.calculation_details') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ __('salary-calculations.doctor_information') }}</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('salary-calculations.name') }}:</span>
                            <span class="font-medium">{{ $calculation->doctorSalary->doctor->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('salary-calculations.doctor_id') }}:</span>
                            <span class="font-medium">{{ $calculation->doctorSalary->doctor->doctor_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('salary-calculations.specialization') }}:</span>
                            <span class="font-medium">{{ $calculation->doctorSalary->doctor->primary_specialization ?? 'Not specified' }}</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ __('salary-calculations.calculation_information') }}</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('salary-calculations.month') }}:</span>
                            <span class="font-medium">{{ $calculation->month->format('F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('salary-calculations.calculated_at') }}:</span>
                            <span class="font-medium">{{ $calculation->calculated_at->format('M j, Y \a\t g:i A') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">{{ __('salary-calculations.status') }}:</span>
                            <span class="font-medium {{ $calculation->locked ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $calculation->locked ? __('salary-calculations.approved') : __('salary-calculations.pending') }}
                            </span>
                        </div>
                        @if($calculation->approvedBy)
                            <div class="flex justify-between">
                                <span class="text-gray-600">{{ __('Approved By') }}:</span>
                                <span class="font-medium">{{ $calculation->approvedBy->name }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments -->
        @if($calculation->payments->count() > 0)
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('salary-calculations.payment_history') }}</h2>
            <div class="space-y-3">
                @foreach($calculation->payments as $payment)
                <div class="flex justify-between items-center p-4 border border-gray-200 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">{{ $payment->payment_date->format('M j, Y') }}</p>
                        <p class="text-sm text-gray-600">{{ __('salary-calculations.amount') }}: ${{ number_format($payment->amount, 2) }}</p>
                        <p class="text-sm text-gray-600">{{ __('salary-calculations.method') }}: {{ ucfirst($payment->payment_method) }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            @if($payment->status === 'paid') bg-green-100 text-green-800
                            @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $payment->status === 'paid' ? __('salary-calculations.paid') : ($payment->status === 'pending' ? __('salary-calculations.pending_payment') : __('salary-calculations.failed')) }}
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