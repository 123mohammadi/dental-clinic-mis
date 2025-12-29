@extends('layouts.app')

@section('title', 'Calculate Salary')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Calculate Salary</h1>
                    <p class="mt-2 text-gray-600">Generate monthly salary calculation for a doctor</p>
                </div>
                <a href="{{ route('salary-calculations.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Salary Calculation Details</h2>
            </div>

            <form action="{{ route('salary-calculations.store') }}" method="POST" class="p-6">
                @csrf

                <div class="space-y-6">
                    <!-- Doctor Selection -->
                    <div>
                        <label for="doctor_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Select Doctor <span class="text-red-500">*</span>
                        </label>
                        <select name="doctor_id" id="doctor_id" required
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('doctor_id') border-red-500 @enderror">
                            <option value="">Choose a doctor...</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}"
                                        data-salary-type="{{ $doctor->salary->salary_type ?? '' }}"
                                        data-base-salary="{{ $doctor->salary->base_salary ?? 0 }}"
                                        data-commission="{{ $doctor->salary->commission_percentage ?? 0 }}">
                                    {{ $doctor->user->name }} ({{ $doctor->doctor_id }}) - {{ ucfirst(str_replace('_', ' ', $doctor->salary->salary_type ?? 'not set')) }}
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Only doctors with salary configurations are shown</p>
                    </div>

                    <!-- Month Selection -->
                    <div>
                        <label for="month" class="block text-sm font-medium text-gray-700 mb-2">
                            Month <span class="text-red-500">*</span>
                        </label>
                        <input type="month" name="month" id="month" required
                               value="{{ old('month', now()->format('Y-m')) }}"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('month') border-red-500 @enderror">
                        @error('month')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Preview Section -->
                    <div id="preview-section" class="hidden bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Salary Preview</h3>
                        <div id="preview-content">
                            <div class="animate-pulse">
                                <div class="h-4 bg-gray-300 rounded w-3/4 mb-2"></div>
                                <div class="h-4 bg-gray-300 rounded w-1/2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('salary-calculations.index') }}"
                       class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-lg transition-colors duration-200">
                        Cancel
                    </a>
                    <button type="button" id="preview-btn"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                        Preview Calculation
                    </button>
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition-colors duration-200">
                        Calculate Salary
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const doctorSelect = document.getElementById('doctor_id');
    const monthInput = document.getElementById('month');
    const previewBtn = document.getElementById('preview-btn');
    const previewSection = document.getElementById('preview-section');
    const previewContent = document.getElementById('preview-content');

    // Preview calculation
    previewBtn.addEventListener('click', function() {
        const doctorId = doctorSelect.value;
        const month = monthInput.value;

        if (!doctorId || !month) {
            alert('Please select both doctor and month');
            return;
        }

        previewBtn.disabled = true;
        previewBtn.textContent = 'Loading...';

        fetch(`/salary-calculations/preview`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                doctor_id: doctorId,
                month: month
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                previewContent.innerHTML = `<div class="text-red-600">${data.error}</div>`;
            } else {
                previewContent.innerHTML = `
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-lg border">
                            <h4 class="font-medium text-gray-900 mb-2">Earnings</h4>
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between">
                                    <span>Base Salary:</span>
                                    <span>$${data.base_salary_earned?.toFixed(2) || '0.00'}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Procedure Earnings:</span>
                                    <span>$${data.procedure_earnings?.toFixed(2) || '0.00'}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Bonuses:</span>
                                    <span>$${data.bonuses?.toFixed(2) || '0.00'}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Overtime:</span>
                                    <span>$${data.overtime_earnings?.toFixed(2) || '0.00'}</span>
                                </div>
                                <hr class="my-2">
                                <div class="flex justify-between font-medium">
                                    <span>Total Earnings:</span>
                                    <span>$${data.total_earnings?.toFixed(2) || '0.00'}</span>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-lg border">
                            <h4 class="font-medium text-gray-900 mb-2">Deductions</h4>
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between">
                                    <span>Deductions:</span>
                                    <span class="text-red-600">-$${data.deductions?.toFixed(2) || '0.00'}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Attendance Deductions:</span>
                                    <span class="text-red-600">-$${data.attendance_deductions?.toFixed(2) || '0.00'}</span>
                                </div>
                                <hr class="my-2">
                                <div class="flex justify-between font-medium text-lg">
                                    <span>Net Salary:</span>
                                    <span class="${data.net_salary >= 0 ? 'text-green-600' : 'text-red-600'}">
                                        $${data.net_salary?.toFixed(2) || '0.00'}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
            previewSection.classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            previewContent.innerHTML = '<div class="text-red-600">Error loading preview</div>';
            previewSection.classList.remove('hidden');
        })
        .finally(() => {
            previewBtn.disabled = false;
            previewBtn.textContent = 'Preview Calculation';
        });
    });

    // Auto-preview when selections change
    doctorSelect.addEventListener('change', function() {
        if (doctorSelect.value && monthInput.value) {
            previewBtn.click();
        }
    });

    monthInput.addEventListener('change', function() {
        if (doctorSelect.value && monthInput.value) {
            previewBtn.click();
        }
    });
});
</script>
@endsection