@extends('layouts.app')

@section('title', 'د بلونو مدیریت')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-clinic-600 to-clinic-800 text-white rounded-lg shadow-lg p-6 mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">د بلونو مدیریت</h1>
                <p class="text-clinic-100">د انوایسونو او پیسو مدیریت سیسټم</p>
            </div>
            <div class="text-right">
                @php
                    $totalRevenue = $billings->where('status', 'paid')->sum('total');
                    $pendingAmount = $billings->whereIn('status', ['pending', 'partially_paid'])->sum('remaining_amount');
                    $overdueCount = $billings->where('status', 'overdue')->count();
                @endphp
                <div class="text-2xl font-bold">{{ number_format($totalRevenue, 2) }} AFN</div>
                <div class="text-sm text-green-100">ټول عواید</div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                <div class="text-xl font-bold">{{ $billings->count() }}</div>
                <div class="text-sm">ټول انوایس</div>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                <div class="text-xl font-bold">{{ $billings->where('status', 'paid')->count() }}</div>
                <div class="text-sm">پرداخت شوی</div>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                <div class="text-xl font-bold text-yellow-300">{{ number_format($pendingAmount, 2) }} AFN</div>
                <div class="text-sm">پاتې</div>
            </div>
            <div class="bg-white bg-opacity-20 rounded-lg p-4 text-center">
                <div class="text-xl font-bold text-red-300">{{ $overdueCount }}</div>
                <div class="text-sm">تېر مهاله</div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">مریض یا انوایس نمبر</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-clinic-500 focus:border-clinic-500"
                       placeholder="نوم یا INV-...">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">حالت</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-clinic-500 focus:border-clinic-500">
                    <option value="">ټول حالات</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>پاتې</option>
                    <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>جزوی پرداخت</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>پرداخت شوی</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>تېر مهاله</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">د نیټې څخه</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-clinic-500 focus:border-clinic-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">تر نیټې</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-clinic-500 focus:border-clinic-500">
            </div>
        </form>

        <div class="flex justify-between items-center mt-4">
            <div class="flex gap-2">
                <button type="submit" form="filter-form" class="bg-clinic-600 text-white px-4 py-2 rounded-lg hover:bg-clinic-700 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    فلټر
                </button>
                <a href="{{ route('billing.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    پاک کړئ
                </a>
            </div>

            @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                <a href="{{ route('billing.create') }}" class="bg-clinic-600 text-white px-6 py-3 rounded-lg hover:bg-clinic-700 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    نوی انوایس
                </a>
            @endif
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="block md:hidden space-y-4">
        @forelse($billings as $billing)
        <div class="bg-white shadow-lg rounded-lg p-4 {{ $billing->status === 'overdue' ? 'border-l-4 border-red-500' : '' }}">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $billing->invoice_number }}</h3>
                    <p class="text-sm text-gray-600">
                        @if($billing->patient)
                            {{ $billing->patient->name }}
                        @else
                            مریض نهشته
                        @endif
                    </p>
                    @if($billing->treatment)
                        <p class="text-xs text-gray-500">{{ $billing->treatment->treatmentType->name }}</p>
                    @endif
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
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

            <div class="grid grid-cols-2 gap-4 mb-3">
                <div>
                    <p class="text-sm text-gray-500">نیټه</p>
                    <p class="font-medium">{{ $billing->invoice_date->format('M j, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">ټولټال</p>
                    <p class="font-medium">{{ number_format($billing->total, 2) }} AFN</p>
                </div>
            </div>

            @if($billing->remaining_amount > 0)
            <div class="mb-3">
                <p class="text-sm text-gray-500">پاتې</p>
                <p class="font-medium text-red-600">{{ number_format($billing->remaining_amount, 2) }} AFN</p>
            </div>
            @endif

            <div class="flex gap-2">
                <a href="{{ route('billing.show', $billing) }}"
                   class="flex-1 bg-clinic-600 text-white text-center py-2 px-4 rounded hover:bg-clinic-700 text-sm">
                    ښودل
                </a>
                <a href="{{ route('invoice.public', $billing->invoice_number) }}" target="_blank"
                   class="flex-1 bg-green-600 text-white text-center py-2 px-4 rounded hover:bg-green-700 text-sm">
                    فرنټ
                </a>
                @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                    <a href="{{ route('billing.pdf', $billing) }}" target="_blank"
                       class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded hover:bg-blue-700 text-sm">
                        PDF
                    </a>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white shadow-lg rounded-lg p-8 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">هیڅ انوایس نشته</h3>
            <p class="text-gray-500 mb-6">تر اوسه پورې انوایس جوړ شوی نه دی</p>
            @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                <a href="{{ route('billing.create') }}" class="bg-clinic-600 text-white px-6 py-3 rounded-lg hover:bg-clinic-700 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    لومړی انوایس جوړ کړئ
                </a>
            @endif
        </div>
        @endforelse
    </div>

    <!-- Desktop Table View -->
    <div class="hidden md:block bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-2 md:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">انوایس نمبر</th>
                        <th class="px-2 md:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مریض</th>
                        <th class="px-2 md:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نیټه</th>
                        <th class="hidden sm:table-cell px-2 md:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ټولټال</th>
                        <th class="hidden md:table-cell px-2 md:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">پاتې</th>
                        <th class="px-2 md:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حالت</th>
                        <th class="px-2 md:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($billings as $billing)
                    <tr class="hover:bg-gray-50 {{ $billing->status === 'overdue' ? 'bg-red-50' : '' }}">
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $billing->invoice_number }}</div>
                            @if($billing->treatment)
                                <div class="text-xs text-gray-500">{{ $billing->treatment->treatmentType->name }}</div>
                            @endif
                        </td>
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                @if($billing->patient)
                                    {{ $billing->patient->name }}
                                @else
                                    مریض نهشته
                                @endif
                            </div>
                            @if($billing->patient)
                                <div class="text-sm text-gray-500 hidden sm:block">{{ $billing->patient->phone }}</div>
                            @endif
                        </td>
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div>{{ $billing->invoice_date->format('M j, Y') }}</div>
                            @if($billing->due_date)
                                <div class="text-xs text-gray-500">سرمهاله: {{ $billing->due_date->format('M j') }}</div>
                            @endif
                        </td>
                        <td class="hidden sm:table-cell px-2 md:px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ number_format($billing->total, 2) }} AFN
                        </td>
                        <td class="hidden md:table-cell px-2 md:px-6 py-4 whitespace-nowrap text-sm">
                            <span class="{{ $billing->remaining_amount > 0 ? 'text-red-600 font-medium' : 'text-green-600' }}">
                                {{ number_format($billing->remaining_amount, 2) }} AFN
                            </span>
                        </td>
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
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
                        </td>
                        <td class="px-2 md:px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-1 sm:gap-2">
                                <a href="{{ route('billing.show', $billing) }}"
                                   class="text-clinic-600 hover:text-clinic-900 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    ښودل
                                </a>

                                <a href="{{ route('invoice.public', $billing->invoice_number) }}" target="_blank"
                                   class="text-green-600 hover:text-green-900 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    فرنټ
                                </a>

                                @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                                    <a href="{{ route('billing.pdf', $billing) }}" target="_blank"
                                       class="text-blue-600 hover:text-blue-900 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        PDF
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">هیڅ انوایس نشته</h3>
                            <p class="text-gray-500 mb-6">تر اوسه پورې انوایس جوړ شوی نه دی</p>
                            @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                                <a href="{{ route('billing.create') }}" class="bg-clinic-600 text-white px-6 py-3 rounded-lg hover:bg-clinic-700 inline-flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    لومړی انوایس جوړ کړئ
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($billings->hasPages())
            <div class="bg-gray-50 px-6 py-4 border-t">
                {{ $billings->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- Mobile Pagination -->
    @if($billings->hasPages())
        <div class="block md:hidden bg-white shadow-lg rounded-lg mt-4">
            <div class="px-4 py-3">
                {{ $billings->appends(request()->query())->links() }}
            </div>
        </div>
    @endif
</div>

<script>
// Auto-submit form when filters change
document.querySelectorAll('select[name="status"]').forEach(select => {
    select.addEventListener('change', () => {
        select.closest('form').submit();
    });
});
</script>
@endsection