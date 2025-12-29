@extends('layouts.app')

@section('title', 'انوایس: ' . $billing->invoice_number)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-lg shadow-lg p-6 mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">انوایس #{{ $billing->invoice_number }}</h1>
                <div class="flex items-center gap-4 text-blue-100">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ $billing->invoice_date->format('M j, Y') }}
                    </span>
                    @if($billing->due_date)
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            سرمهاله: {{ $billing->due_date->format('M j, Y') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Status Badge -->
                <div class="text-right">
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold
                        {{ $billing->status == 'paid' ? 'bg-green-100 text-green-800' :
                           ($billing->status == 'partially_paid' ? 'bg-yellow-100 text-yellow-800' :
                           ($billing->status == 'overdue' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                        @switch($billing->status)
                            @case('paid')
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                پرداخت شوی
                                @break
                            @case('partially_paid')
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                جزوی پرداخت
                                @break
                            @case('pending')
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                پاتې
                                @break
                            @case('overdue')
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                تېر مهاله
                                @break
                        @endswitch
                    </span>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <a href="{{ route('billing.pdf', $billing) }}" target="_blank"
                       class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 font-medium flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        PDF
                    </a>
                    <a href="{{ route('billing.excel', $billing) }}"
                       class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 font-medium flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Patient & Treatment Information -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        د مریض او ټریټمنټ معلومات
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Patient Info -->
                        <div class="space-y-3">
                            <h3 class="font-semibold text-gray-900 border-b pb-2">د مریض معلومات</h3>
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

                        <!-- Treatment Info -->
                        <div class="space-y-3">
                            <h3 class="font-semibold text-gray-900 border-b pb-2">د ټریټمنټ معلومات</h3>
                            @if($billing->treatment)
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
                            @else
                                <p class="text-gray-500 italic">هیڅ ټریټمنټ نه دی تړلی</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Breakdown -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        د انوایس تفصیل
                    </h2>
                </div>
                <div class="p-6">
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="space-y-3">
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

                            <div class="flex justify-between items-center py-3 border-t-2 border-gray-300">
                                <span class="text-lg font-bold text-gray-900">پاتې</span>
                                <span class="text-lg font-bold {{ $billing->remaining_amount > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format($billing->remaining_amount, 2) }} AFN
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($billing->notes)
                    <div class="mt-6">
                        <h4 class="font-medium text-gray-900 mb-2">نوټس</h4>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-blue-800 whitespace-pre-wrap">{{ $billing->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Payment History -->
            @if($billing->payments->count() > 0)
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        د پیسو تاریخچه ({{ $billing->payments->count() }})
                    </h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($billing->payments as $payment)
                    <div class="p-6 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="text-lg font-semibold text-green-600">
                                        {{ number_format($payment->amount, 2) }} AFN
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        {{ $payment->payment_method == 'cash' ? 'bg-green-100 text-green-800' :
                                           ($payment->payment_method == 'card' ? 'bg-blue-100 text-blue-800' :
                                           'bg-purple-100 text-purple-800') }}">
                                        @switch($payment->payment_method)
                                            @case('cash')
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                                کیش
                                                @break
                                            @case('card')
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                                </svg>
                                                کارټ
                                                @break
                                            @case('bank_transfer')
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                                </svg>
                                                بانک ټرانسفر
                                                @break
                                        @endswitch
                                    </span>
                                </div>

                                <div class="text-sm text-gray-600 space-y-1">
                                    <div>نیټه: {{ $payment->payment_date->format('l, F j, Y \a\t g:i A') }}</div>
                                    @if($payment->notes)
                                        <div>نوټس: {{ $payment->notes }}</div>
                                    @endif
                                    <div class="text-xs text-gray-500">
                                        ریکارډ شوی: {{ $payment->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>

                            <div class="text-right">
                                <div class="text-sm text-gray-500 mb-1">د انوایس پاتې</div>
                                <div class="text-lg font-bold {{ $billing->remaining_amount > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format(max(0, $billing->total - $billing->payments->where('id', '<=', $payment->id)->sum('amount')), 2) }} AFN
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Payment Recording -->
            @if(in_array(auth()->user()->role, ['admin', 'receptionist']) && $billing->remaining_amount > 0)
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-green-50 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-green-800 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        پیسې ریکارډ کول
                    </h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('billing.payment', $billing) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">مقدار (AFN)</label>
                            <input type="number" name="amount" step="0.01" max="{{ $billing->remaining_amount }}"
                                   placeholder="{{ number_format($billing->remaining_amount, 2) }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('amount') border-red-500 @enderror" required>
                            @error('amount') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">د پیسو طریقه</label>
                            <select name="method" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                                <option value="">طریقه انتخاب کړئ</option>
                                <option value="cash">کیش</option>
                                <option value="card">کارټ</option>
                                <option value="bank_transfer">بانک ټرانسفر</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">د پیسو نیټه</label>
                            <input type="date" name="payment_date" value="{{ now()->format('Y-m-d') }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">نوټس (اختیاري)</label>
                            <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                      placeholder="د پیسو په اړه اضافي معلومات..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 font-medium flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            پیسې ریکارډ کړئ
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Overdue Alert -->
            @if($billing->status === 'overdue')
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-red-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    <div>
                        <h4 class="font-medium text-red-800">تېر مهاله انوایس</h4>
                        <p class="text-red-700 text-sm mt-1">
                            دا انوایس {{ $billing->due_date->diffInDays() }} ورځې تېر مهاله دی.
                            مهرباني وکړئ ژر تر ژره پیسې ریکارډ کړئ.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">عملیات</h3>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('billing.index') }}" class="w-full bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition block">
                        بلونو لیست ته وګرځئ
                    </a>

                    <a href="{{ route('patients.show', $billing->patient) }}" class="w-full bg-indigo-600 text-white text-center py-2 px-4 rounded-lg hover:bg-indigo-700 transition block">
                        مریض پروفایل وګورئ
                    </a>

                    @if($billing->treatment)
                    <a href="{{ route('treatments.show', $billing->treatment) }}" class="w-full bg-purple-600 text-white text-center py-2 px-4 rounded-lg hover:bg-purple-700 transition block">
                        ټریټمنټ تفصیل وګورئ
                    </a>
                    @endif
                </div>
            </div>

            <!-- Invoice Summary -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">انوایس خلاصه</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">انوایس نمبر:</span>
                            <span class="font-medium">{{ $billing->invoice_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">جوړ شوی:</span>
                            <span class="font-medium">{{ $billing->created_at->format('M j, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">ټول پیسې:</span>
                            <span class="font-medium">{{ number_format($billing->total, 2) }} AFN</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">پرداخت شوی:</span>
                            <span class="font-medium text-green-600">{{ number_format($billing->paid_amount, 2) }} AFN</span>
                        </div>
                        <div class="flex justify-between border-t pt-2">
                            <span class="font-medium text-gray-900">پاتې:</span>
                            <span class="font-bold {{ $billing->remaining_amount > 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ number_format($billing->remaining_amount, 2) }} AFN
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection