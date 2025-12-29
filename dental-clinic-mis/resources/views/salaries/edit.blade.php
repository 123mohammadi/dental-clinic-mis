@extends('layouts.app')

@section('title', 'Edit Doctor Salary')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Doctor Salary</h1>
                    <p class="mt-2 text-gray-600">{{ $salary->doctor->user->name }} - {{ $salary->doctor->doctor_id }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('salaries.show', $salary) }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        View Salary
                    </a>
                    <a href="{{ route('salaries.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Back to Salaries
                    </a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form action="{{ route('salaries.update', $salary) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Salary Type -->
                    <div>
                        <label for="salary_type" class="block text-sm font-medium text-gray-700">Salary Type</label>
                        <select name="salary_type" id="salary_type"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="fixed" {{ $salary->salary_type === 'fixed' ? 'selected' : '' }}>Fixed Monthly Salary</option>
                            <option value="per_patient" {{ $salary->salary_type === 'per_patient' ? 'selected' : '' }}>Per Patient / Per Visit</option>
                            <option value="per_procedure" {{ $salary->salary_type === 'per_procedure' ? 'selected' : '' }}>Per Procedure</option>
                            <option value="percentage" {{ $salary->salary_type === 'percentage' ? 'selected' : '' }}>Percentage Based</option>
                            <option value="hybrid" {{ $salary->salary_type === 'hybrid' ? 'selected' : '' }}>Hybrid (Fixed + Percentage)</option>
                        </select>
                        @error('salary_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Base Salary -->
                    <div>
                        <label for="base_salary" class="block text-sm font-medium text-gray-700">Base Salary ($)</label>
                        <input type="number" step="0.01" name="base_salary" id="base_salary" value="{{ old('base_salary', $salary->base_salary) }}"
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
                               value="{{ old('commission_percentage', $salary->commission_percentage) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="0.00">
                        @error('commission_percentage')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Working Days per Week -->
                    <div>
                        <label for="working_days_per_week" class="block text-sm font-medium text-gray-700">Working Days per Week</label>
                        <input type="number" min="1" max="7" name="working_days_per_week" id="working_days_per_week"
                               value="{{ old('working_days_per_week', $salary->working_days_per_week) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('working_days_per_week')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Daily Working Hours -->
                    <div>
                        <label for="daily_working_hours" class="block text-sm font-medium text-gray-700">Daily Working Hours</label>
                        <input type="number" step="0.5" min="1" max="24" name="daily_working_hours" id="daily_working_hours"
                               value="{{ old('daily_working_hours', $salary->daily_working_hours) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('daily_working_hours')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Overtime Rate -->
                    <div>
                        <label for="overtime_rate" class="block text-sm font-medium text-gray-700">Overtime Rate (Multiplier)</label>
                        <input type="number" step="0.1" min="1" name="overtime_rate" id="overtime_rate"
                               value="{{ old('overtime_rate', $salary->overtime_rate) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('overtime_rate')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contract Start Date -->
                    <div>
                        <label for="contract_start_date" class="block text-sm font-medium text-gray-700">Contract Start Date</label>
                        <input type="date" name="contract_start_date" id="contract_start_date"
                               value="{{ old('contract_start_date', $salary->contract_start_date?->format('Y-m-d')) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('contract_start_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contract End Date -->
                    <div>
                        <label for="contract_end_date" class="block text-sm font-medium text-gray-700">Contract End Date</label>
                        <input type="date" name="contract_end_date" id="contract_end_date"
                               value="{{ old('contract_end_date', $salary->contract_end_date?->format('Y-m-d')) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        @error('contract_end_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-6 flex justify-end">
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg transition-colors duration-200">
                        Update Salary Configuration
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection