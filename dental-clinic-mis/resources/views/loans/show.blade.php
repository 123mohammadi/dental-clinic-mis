@extends('layouts.app')

@section('title', 'قرض تفصیلات')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="{{ route('loans.index') }}"
                       class="text-clinic-600 hover:text-clinic-900 transition-colors duration-150">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">قرض #{{ $loan->id }}</h1>
                        <p class="mt-2 text-gray-600">{{ $loan->patient->name }} - {{ $loan->patient->patient_id }}</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('loans.edit', $loan) }}"
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        سمول
                    </a>
                    <button type="button"
                            onclick="openDeleteModal({{ $loan->id }})"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        لیرې کول
                    </button>
                </div>
            </div>
        </div>

        <!-- Loan Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">

            <!-- Main Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">قرض معلومات</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">ناروغ</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $loan->patient->name }}</p>
                            <p class="text-xs text-gray-500">{{ $loan->patient->patient_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">قرض اندازه</label>
                            <p class="mt-1 text-sm text-gray-900">{{ number_format($loan->loan_amount, 2) }} افغانی</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">د ورکولو نېټه</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $loan->disbursement_date->format('Y-m-d') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">د بیرته ورکولو موده</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $loan->repayment_period ?: '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">د بیرته ورکړې نېټه</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $loan->repayment_date ? $loan->repayment_date->format('Y-m-d') : '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">پاتې اندازه</label>
                            <p class="mt-1 text-sm text-gray-900">{{ number_format($loan->remaining_amount, 2) }} افغانی</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">حالت</label>
                            <p class="mt-1">
                                @if($loan->status == 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        فعال
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        بشپړ شوی
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-500">دلیل</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $loan->reason ?: '-' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-500">یادښتونه</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $loan->notes ?: '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Installments -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">قسطونه</h2>
                        @if($loan->status == 'active')
                            <button type="button"
                                    onclick="openInstallmentModal()"
                                    class="bg-clinic-600 hover:bg-clinic-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                نوی قسط
                            </button>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">شمېره</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">اندازه</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">د ورکولو نېټه</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">حالت</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">پاتې اندازه</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">یادښتونه</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($loan->installments as $installment)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $installment->installment_number }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($installment->amount, 2) }} افغانی</td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $installment->payment_date->format('Y-m-d') }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ $installment->status_label }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($installment->remaining_amount, 2) }} افغانی</td>
                                        <td class="px-4 py-4 text-sm text-gray-900">{{ $installment->notes ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                            هیڅ قسط نه دی ثبت شوی
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Progress -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">پروګرس</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">ورکړل شوی</span>
                            <span class="font-medium">{{ number_format($loan->loan_amount - $loan->remaining_amount, 2) }} افغانی</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">پاتې</span>
                            <span class="font-medium">{{ number_format($loan->remaining_amount, 2) }} افغانی</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-clinic-600 h-2 rounded-full" style="width: {{ $loan->progress_percentage }}%"></div>
                        </div>
                        <div class="text-center text-sm text-gray-600">{{ $loan->progress_percentage }}% بشپړ</div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">آمار</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">ټول قسطونه</span>
                            <span class="font-medium">{{ $loan->installments->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">ورکړل شوي قسطونه</span>
                            <span class="font-medium">{{ $loan->installments->where('status', 'paid')->count() }}</span>
                        </div>
                        @if($loan->is_overdue)
                            <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-sm text-red-800">دا قرض تېر مهاله دی!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<x-modal name="delete-loan-modal" :show="false" maxWidth="md">
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">آیا ډاډه یاست؟</h2>
        <p class="mt-2 text-sm text-gray-600">تاسو د دې قرض د لیرې کولو په حال کې یاست. دا عمل نه شي بېرته راګرځیدلی.</p>
        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'delete-loan-modal' }))" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                لغوه
            </button>
            <form method="POST" action="{{ route('loans.destroy', $loan) }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                    هو، لیرې کړئ
                </button>
            </form>
        </div>
    </div>
</x-modal>

<!-- Add Installment Modal -->
<x-modal name="add-installment-modal" :show="false" maxWidth="md">
    <form method="POST" action="{{ route('loans.addInstallment', $loan) }}" class="p-6">
        @csrf
        <h2 class="text-lg font-medium text-gray-900 mb-4">نوی قسط اضافه کړئ</h2>

        <div class="space-y-4">
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                    اندازه <span class="text-red-500">*</span>
                </label>
                <input type="number" id="amount" name="amount" step="0.01" min="0" max="{{ $loan->remaining_amount }}"
                       class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent"
                       placeholder="0.00" required>
            </div>

            <div>
                <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-2">
                    د ورکولو نېټه <span class="text-red-500">*</span>
                </label>
                <input type="date" id="payment_date" name="payment_date" value="{{ date('Y-m-d') }}"
                       class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent" required>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                    یادښتونه
                </label>
                <textarea id="notes" name="notes" rows="3"
                          class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent"
                          placeholder="اضافی یادښتونه"></textarea>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'add-installment-modal' }))" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                لغوه
            </button>
            <button type="submit" class="px-4 py-2 bg-clinic-600 text-white rounded-lg hover:bg-clinic-700 transition-colors duration-200">
                اضافه کړئ
            </button>
        </div>
    </form>
</x-modal>

<script>
function openDeleteModal(id) {
    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-loan-modal' }));
}

function openInstallmentModal() {
    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'add-installment-modal' }));
}
</script>

@endsection