@extends('layouts.public')

@section('title', 'Invoice: ' . $billing->invoice_number)

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Invoice Header -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-8 text-white">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">دندان کلینیک</h1>
                        <p class="text-blue-100">Dental Clinic Invoice</p>
                    </div>
                    <div class="text-right">
                        <h2 class="text-2xl font-bold mb-2">Invoice #{{ $billing->invoice_number }}</h2>
                        <div class="flex items-center gap-2 text-blue-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $billing->invoice_date->format('M j, Y') }}
                        </div>
                        @if($billing->due_date)
                        <div class="flex items-center gap-2 text-blue-100 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Due: {{ $billing->due_date->format('M j, Y') }}
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Status Badge -->
                <div class="mt-6">
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold
                        {{ $billing->status == 'paid' ? 'bg-green-100 text-green-800' :
                           ($billing->status == 'partially_paid' ? 'bg-yellow-100 text-yellow-800' :
                           ($billing->status == 'overdue' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                        @switch($billing->status)
                            @case('paid')
                                پرداخت شوی
                                @break
                            @case('partially_paid')
                                جزوی پرداخت
                                @break
                            @case('pending')
                                پاتې
                                @break
                            @case('overdue')
                                تېر مهاله
                                @break
                            @default
                                {{ $billing->status }}
                        @endswitch
                    </span>
                </div>
            </div>

            <div class="px-6 py-8">
                <!-- Patient Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">د مریض معلومات</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">نوم:</span>
                                <span class="font-medium">{{ $billing->patient->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">مریض ID:</span>
                                <span class="font-medium">{{ $billing->patient->patient_id ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">فون:</span>
                                <span class="font-medium">{{ $billing->patient->phone ?? 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">ایمیل:</span>
                                <span class="font-medium">{{ $billing->patient->email ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    @if($billing->treatment)
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 border-b pb-2 mb-4">د ټریټمنټ معلومات</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">ټریټمنټ:</span>
                                <span class="font-medium">{{ $billing->treatment->treatmentType->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">ډاکټر:</span>
                                <span class="font-medium">{{ $billing->treatment->doctor->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">نیټه:</span>
                                <span class="font-medium">{{ $billing->treatment->treatment_date->format('M j, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">حالت:</span>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                    {{ $billing->treatment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $billing->treatment->status)) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Invoice Details -->
                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">د انوایس تفصیل</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تفصیل</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">مقدار</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">قیمت</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">مجموعه</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        @if($billing->treatment)
                                            {{ $billing->treatment->treatmentType->name }}
                                        @else
                                            Treatment Service
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">1</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($billing->subtotal, 2) }} AFN</td>
                                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ number_format($billing->subtotal, 2) }} AFN</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals -->
                    <div class="mt-6 border-t pt-6">
                        <div class="flex justify-end">
                            <div class="w-full max-w-xs space-y-2">
                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <span class="text-gray-700">سبټوټل</span>
                                    <span class="font-medium">{{ number_format($billing->subtotal, 2) }} AFN</span>
                                </div>

                                @if($billing->discount > 0)
                                <div class="flex justify-between items-center py-2 border-b border-gray-200 text-green-600">
                                    <span>ډسکاونټ</span>
                                    <span class="font-medium">-{{ number_format($billing->discount, 2) }} AFN</span>
                                </div>
                                @endif

                                @if($billing->tax > 0)
                                <div class="flex justify-between items-center py-2 border-b border-gray-200">
                                    <span class="text-gray-700">ټیکس</span>
                                    <span class="font-medium">{{ number_format($billing->tax, 2) }} AFN</span>
                                </div>
                                @endif

                                <div class="flex justify-between items-center py-3 border-b-2 border-gray-300 text-lg font-bold">
                                    <span class="text-gray-900">ټولټال</span>
                                    <span class="text-blue-600">{{ number_format($billing->total, 2) }} AFN</span>
                                </div>

                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-700">پرداخت شوی</span>
                                    <span class="font-medium text-green-600">{{ number_format($billing->paid_amount, 2) }} AFN</span>
                                </div>

                                <div class="flex justify-between items-center py-3 border-t-2 border-gray-300 text-lg font-bold">
                                    <span class="text-lg font-bold text-gray-900">پاتې</span>
                                    <span class="text-lg font-bold {{ $billing->remaining_amount > 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ number_format($billing->remaining_amount, 2) }} AFN
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment History -->
                @if($billing->payments->count() > 0)
                <div class="bg-white border border-gray-200 rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">د پیسو تاریخچه</h3>

                    <div class="space-y-4">
                        @foreach($billing->payments as $payment)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ number_format($payment->amount, 2) }} AFN</p>
                                    <p class="text-sm text-gray-500">{{ $payment->created_at->format('M j, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">باقي پاتې</p>
                                <p class="font-medium {{ max(0, $billing->total - $billing->payments->where('id', '<=', $payment->id)->sum('amount')) > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format(max(0, $billing->total - $billing->payments->where('id', '<=', $payment->id)->sum('amount')), 2) }} AFN
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Notes -->
                @if($billing->notes)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">نوټس</h3>
                    <p class="text-blue-800 whitespace-pre-wrap">{{ $billing->notes }}</p>
                </div>
                @endif

                <!-- Footer -->
                <div class="text-center text-gray-500 text-sm">
                    <p>Thank you for choosing Dental Clinic. We appreciate your business!</p>
                    <p class="mt-2">For any questions, please contact us.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection