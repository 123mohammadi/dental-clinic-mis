@extends('layouts.app')

@section('title', 'Edit Salary Calculation')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Salary Calculation</h1>
                    <p class="mt-2 text-gray-600">{{ $calculation->doctorSalary->doctor->user->name }} - {{ $calculation->month->format('F Y') }}</p>
                </div>
                <a href="{{ route('salary-calculations.show', $calculation) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Details
                </a>
            </div>
        </div>

        @if($calculation->locked)
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Calculation is Locked</h3>
                        <p class="text-sm text-red-700">This salary calculation has been approved and cannot be edited.</p>
                    </div>
                </div>
            </div>
        @else
            <!-- Form -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Edit Salary Calculation Values</h2>
                    <p class="text-sm text-gray-600 mt-1">Modify the calculated amounts below. Changes will automatically update the net salary.</p>
                </div>

                <form action="{{ route('salary-calculations.update', $calculation) }}" method="POST" class="p-6" id="edit-form">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-6">
                        <!-- Earnings Section -->
                        <div class="bg-green-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-green-900 mb-4">Earnings</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="base_salary_earned" class="block text-sm font-medium text-gray-700 mb-2">
                                        Base Salary Earned
                                    </label>
                                    <input type="number" name="base_salary_earned" id="base_salary_earned" step="0.01" required
                                           value="{{ old('base_salary_earned', $calculation->base_salary_earned) }}"
                                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('base_salary_earned') border-red-500 @enderror">
                                    @error('base_salary_earned')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="procedure_earnings" class="block text-sm font-medium text-gray-700 mb-2">
                                        Procedure Earnings
                                    </label>
                                    <input type="number" name="procedure_earnings" id="procedure_earnings" step="0.01" required
                                           value="{{ old('procedure_earnings', $calculation->procedure_earnings) }}"
                                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('procedure_earnings') border-red-500 @enderror">
                                    @error('procedure_earnings')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="bonuses" class="block text-sm font-medium text-gray-700 mb-2">
                                        Bonuses
                                    </label>
                                    <input type="number" name="bonuses" id="bonuses" step="0.01" required
                                           value="{{ old('bonuses', $calculation->bonuses) }}"
                                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('bonuses') border-red-500 @enderror">
                                    @error('bonuses')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="overtime_earnings" class="block text-sm font-medium text-gray-700 mb-2">
                                        Overtime Earnings
                                    </label>
                                    <input type="number" name="overtime_earnings" id="overtime_earnings" step="0.01" required
                                           value="{{ old('overtime_earnings', $calculation->overtime_earnings) }}"
                                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('overtime_earnings') border-red-500 @enderror">
                                    @error('overtime_earnings')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Deductions Section -->
                        <div class="bg-red-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-red-900 mb-4">Deductions</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="deductions" class="block text-sm font-medium text-gray-700 mb-2">
                                        General Deductions
                                    </label>
                                    <input type="number" name="deductions" id="deductions" step="0.01" required
                                           value="{{ old('deductions', $calculation->deductions) }}"
                                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('deductions') border-red-500 @enderror">
                                    @error('deductions')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="attendance_deductions" class="block text-sm font-medium text-gray-700 mb-2">
                                        Attendance Deductions
                                    </label>
                                    <input type="number" name="attendance_deductions" id="attendance_deductions" step="0.01" required
                                           value="{{ old('attendance_deductions', $calculation->attendance_deductions) }}"
                                           class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent @error('attendance_deductions') border-red-500 @enderror">
                                    @error('attendance_deductions')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Summary Section -->
                        <div class="bg-blue-50 rounded-lg p-4">
                            <h3 class="text-lg font-medium text-blue-900 mb-4">Summary</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600" id="total-earnings">
                                        ${{ number_format($calculation->total_earnings, 2) }}
                                    </div>
                                    <div class="text-sm text-gray-600">Total Earnings</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-red-600" id="total-deductions">
                                        ${{ number_format($calculation->deductions + $calculation->attendance_deductions, 2) }}
                                    </div>
                                    <div class="text-sm text-gray-600">Total Deductions</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600" id="net-salary">
                                        ${{ number_format($calculation->net_salary, 2) }}
                                    </div>
                                    <div class="text-sm text-gray-600">Net Salary</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="mt-8 flex justify-end space-x-4">
                        <a href="{{ route('salary-calculations.show', $calculation) }}"
                           class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-lg transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                            Update Calculation
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>

@if(!$calculation->locked)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('edit-form');
    const inputs = form.querySelectorAll('input[type="number"]');

    function updateSummary() {
        const baseSalary = parseFloat(document.getElementById('base_salary_earned').value) || 0;
        const procedureEarnings = parseFloat(document.getElementById('procedure_earnings').value) || 0;
        const bonuses = parseFloat(document.getElementById('bonuses').value) || 0;
        const overtimeEarnings = parseFloat(document.getElementById('overtime_earnings').value) || 0;
        const deductions = parseFloat(document.getElementById('deductions').value) || 0;
        const attendanceDeductions = parseFloat(document.getElementById('attendance_deductions').value) || 0;

        const totalEarnings = baseSalary + procedureEarnings + bonuses + overtimeEarnings;
        const totalDeductions = deductions + attendanceDeductions;
        const netSalary = totalEarnings - totalDeductions;

        document.getElementById('total-earnings').textContent = '$' + totalEarnings.toFixed(2);
        document.getElementById('total-deductions').textContent = '$' + totalDeductions.toFixed(2);
        document.getElementById('net-salary').textContent = '$' + netSalary.toFixed(2);

        // Update colors based on values
        const netSalaryElement = document.getElementById('net-salary');
        netSalaryElement.className = netSalary >= 0 ? 'text-2xl font-bold text-blue-600' : 'text-2xl font-bold text-red-600';
    }

    inputs.forEach(input => {
        input.addEventListener('input', updateSummary);
    });

    // Initial calculation
    updateSummary();
});
</script>
@endif
@endsection