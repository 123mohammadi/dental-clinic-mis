@extends('layouts.app')

@section('title', 'قرض سمول')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('loans.show', $loan) }}"
                   class="text-clinic-600 hover:text-clinic-900 transition-colors duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">قرض سمول #{{ $loan->id }}</h1>
                    <p class="mt-2 text-gray-600">{{ $loan->patient->name }}</p>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form method="POST" action="{{ route('loans.update', $loan) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Patient -->
                    <div>
                        <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-2">
                            ناروغ <span class="text-red-500">*</span>
                        </label>
                        <select id="patient_id" name="patient_id"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('patient_id') border-red-500 @enderror">
                            <option value="">ناروغ انتخاب کړئ</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id', $loan->patient_id) == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->name }} ({{ $patient->patient_id }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Loan Amount -->
                    <div>
                        <label for="loan_amount" class="block text-sm font-medium text-gray-700 mb-2">
                            قرض اندازه <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="loan_amount" name="loan_amount" step="0.01" min="0"
                               value="{{ old('loan_amount', $loan->loan_amount) }}"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('loan_amount') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('loan_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Disbursement Date -->
                    <div>
                        <label for="disbursement_date" class="block text-sm font-medium text-gray-700 mb-2">
                            د ورکولو نېټه <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="disbursement_date" name="disbursement_date"
                               value="{{ old('disbursement_date', $loan->disbursement_date->format('Y-m-d')) }}"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('disbursement_date') border-red-500 @enderror">
                        @error('disbursement_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Repayment Period -->
                    <div>
                        <label for="repayment_period" class="block text-sm font-medium text-gray-700 mb-2">
                            د بیرته ورکولو موده
                        </label>
                        <input type="text" id="repayment_period" name="repayment_period"
                               value="{{ old('repayment_period', $loan->repayment_period) }}"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('repayment_period') border-red-500 @enderror"
                               placeholder="مثال: 6 میاشتې">
                        @error('repayment_period')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Repayment Date -->
                    <div>
                        <label for="repayment_date" class="block text-sm font-medium text-gray-700 mb-2">
                            د بیرته ورکړې نېټه
                        </label>
                        <input type="date" id="repayment_date" name="repayment_date"
                               value="{{ old('repayment_date', $loan->repayment_date ? $loan->repayment_date->format('Y-m-d') : '') }}"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('repayment_date') border-red-500 @enderror">
                        @error('repayment_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            حالت <span class="text-red-500">*</span>
                        </label>
                        <select id="status" name="status"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('status') border-red-500 @enderror">
                            <option value="active" {{ old('status', $loan->status) == 'active' ? 'selected' : '' }}>فعال</option>
                            <option value="completed" {{ old('status', $loan->status) == 'completed' ? 'selected' : '' }}>بشپړ شوی</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remaining Amount -->
                    <div>
                        <label for="remaining_amount" class="block text-sm font-medium text-gray-700 mb-2">
                            پاتې اندازه
                        </label>
                        <input type="number" id="remaining_amount" name="remaining_amount" step="0.01" min="0"
                               value="{{ old('remaining_amount', $loan->remaining_amount) }}"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('remaining_amount') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('remaining_amount')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Reason -->
                    <div class="md:col-span-2">
                        <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">
                            دلیل
                        </label>
                        <textarea id="reason" name="reason" rows="3"
                                  class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('reason') border-red-500 @enderror"
                                  placeholder="د قرض دلیل وارد کړئ">{{ old('reason', $loan->reason) }}</textarea>
                        @error('reason')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            یادښتونه
                        </label>
                        <textarea id="notes" name="notes" rows="3"
                                  class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('notes') border-red-500 @enderror"
                                  placeholder="اضافی یادښتونه">{{ old('notes', $loan->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('loans.show', $loan) }}"
                       class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        لغوه
                    </a>
                    <button type="submit"
                            class="px-6 py-3 bg-clinic-600 hover:bg-clinic-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        تازه کړئ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection