@extends('layouts.app')

@section('title', 'Create Doctor Salary')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Create Doctor Salary</h1>
                    <p class="mt-2 text-gray-600">Set up salary configuration for a doctor</p>
                </div>
                <a href="{{ route('salaries.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    Back to Salaries
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form action="{{ route('salaries.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <!-- Doctor Selection -->
                    <div>
                        <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Select Doctor <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="doctor_id" id="doctor_id" required
                                    class="block w-full px-4 py-3 border-2 border-gray-300 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white appearance-none cursor-pointer transition-all duration-200 hover:border-indigo-400 @error('doctor_id') border-red-500 @enderror">
                                <option value="">Choose a doctor...</option>
                                @forelse($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" 
                                            {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}
                                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}
                                            data-has-salary="{{ $doctor->salary ? 'yes' : 'no' }}">
                                        {{ $doctor->user->name }} - {{ $doctor->doctor_id }}
                                        @if($doctor->primary_specialization)
                                            - {{ ucfirst(str_replace('_', ' ', $doctor->primary_specialization)) }}
                                        @endif
                                        @if($doctor->salary)
                                            (Salary Already Configured)
                                        @endif
                                    </option>
                                @empty
                                    <option value="" disabled>No doctors available</option>
                                @endforelse
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        @error('doctor_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @if($doctors->count() > 0)
                            <p class="mt-2 text-sm text-gray-500">
                                <span class="font-medium">Note:</span> Showing {{ $doctors->count() }} active doctor(s). Doctors with existing salary configurations are marked. If you select a doctor with existing salary, you'll be redirected to update it.
                            </p>
                        @else
                            <p class="mt-2 text-sm text-yellow-600">
                                <span class="font-medium">Warning:</span> No active doctors found. Please add doctors first.
                            </p>
                        @endif
                    </div>

                    <!-- Salary Type -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <label for="salary_type" class="block text-sm font-medium text-gray-700">Salary Type</label>
                        <select name="salary_type" id="salary_type"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="fixed">Fixed Monthly Salary</option>
                            <option value="per_patient">Per Patient / Per Visit</option>
                            <option value="per_procedure">Per Procedure</option>
                            <option value="percentage">Percentage Based</option>
                            <option value="hybrid">Hybrid (Fixed + Percentage)</option>
                        </select>
                        @error('salary_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Base Salary -->
                    <div>
                        <label for="base_salary" class="block text-sm font-medium text-gray-700">Base Salary ($)</label>
                        <input type="number" step="0.01" name="base_salary" id="base_salary"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="0.00">
                        @error('base_salary')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Commission Percentage -->
                    <div>
                        <label for="commission_percentage" class="block text-sm font-medium text-gray-700">Commission Percentage (%)</label>
                        <input type="number" step="0.01" max="100" name="commission_percentage" id="commission_percentage"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="0.00">
                        @error('commission_percentage')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Working Days per Week -->
                    <div>
                        <label for="working_days_per_week" class="block text-sm font-medium text-gray-700">Working Days per Week</label>
                        <input type="number" min="1" max="7" name="working_days_per_week" id="working_days_per_week" value="5"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('working_days_per_week')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Daily Working Hours -->
                    <div>
                        <label for="daily_working_hours" class="block text-sm font-medium text-gray-700">Daily Working Hours</label>
                        <input type="number" step="0.5" min="1" max="24" name="daily_working_hours" id="daily_working_hours" value="8.00"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('daily_working_hours')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Overtime Rate -->
                    <div>
                        <label for="overtime_rate" class="block text-sm font-medium text-gray-700">Overtime Rate (Multiplier)</label>
                        <input type="number" step="0.1" min="1" name="overtime_rate" id="overtime_rate" value="1.50"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('overtime_rate')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contract Start Date -->
                    <div>
                        <label for="contract_start_date" class="block text-sm font-medium text-gray-700">Contract Start Date</label>
                        <input type="date" name="contract_start_date" id="contract_start_date"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('contract_start_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contract End Date -->
                    <div>
                        <label for="contract_end_date" class="block text-sm font-medium text-gray-700">Contract End Date</label>
                        <input type="date" name="contract_end_date" id="contract_end_date"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('contract_end_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-6 flex justify-end">
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg transition-colors duration-200">
                        Create Salary Configuration
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection