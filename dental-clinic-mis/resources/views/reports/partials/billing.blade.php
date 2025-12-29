<!-- Billing Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټول انوایسونه</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total_invoices'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټول عاید</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ number_format($stats['total_revenue'], 2) }} AFN</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">معلق مقدار</h3>
        <p class="text-3xl font-bold text-red-600 mt-2">{{ number_format($stats['pending_amount'], 2) }} AFN</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">معوق مقدار</h3>
        <p class="text-3xl font-bold text-orange-600 mt-2">{{ number_format($stats['overdue_amount'], 2) }} AFN</p>
    </div>
</div>

<!-- Payment Method Breakdown -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د پرداخت میتود</h3>
        <canvas id="paymentMethodChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د انوایس حالت</h3>
        <canvas id="invoiceStatusChart" height="200"></canvas>
    </div>
</div>

<!-- Billings Table -->
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-xl font-semibold">د انوایسونو لیست</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">آی ډي</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مریض</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د انوایس نیټه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د سر نیټه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ټول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حالت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د پرداخت میتود</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">یادښتونه</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($billings ?? [] as $billing)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $billing->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $billing->patient->name }}<br>
                        <small class="text-gray-500">{{ $billing->patient->phone }}</small>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $billing->invoice_date }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $billing->due_date }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">{{ number_format($billing->total, 2) }} AFN</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($billing->status === 'paid') bg-green-100 text-green-800
                            @elseif($billing->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($billing->status === 'overdue') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            @if($billing->status === 'paid') پرداخت شوی
                            @elseif($billing->status === 'pending') معلق
                            @elseif($billing->status === 'overdue') معوق
                            @else {{ ucfirst($billing->status) }}
                            @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $billing->payment_method ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $billing->notes ?? 'N/A' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">هیڅ انوایس نه دی موندل شوی</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($billings) && $billings->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $billings->links() }}
    </div>
    @endif
</div>

<!-- Invoice Status Breakdown -->
@if(isset($stats['by_status']) && count($stats['by_status']) > 0)
<div class="mt-8 bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-xl font-semibold">د انوایس حالتونو تجزیه</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حالت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شمیر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ټول مقدار</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">اوسط مقدار</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($stats['by_status'] as $status)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        @if($status['status'] === 'paid') پرداخت شوی
                        @elseif($status['status'] === 'pending') معلق
                        @elseif($status['status'] === 'overdue') معوق
                        @else {{ ucfirst($status['status']) }}
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $status['count'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">{{ number_format($status['amount'], 2) }} AFN</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($status['count'] > 0)
                            {{ number_format($status['amount'] / $status['count'], 2) }} AFN
                        @else
                            0 AFN
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Payment Method Chart (Mock data - should be calculated from actual data)
    new Chart(document.getElementById('paymentMethodChart'), {
        type: 'pie',
        data: {
            labels: ['نغد', 'کارت', 'آنلاین', 'نور'],
            datasets: [{
                data: [45, 25, 20, 10], // This should be calculated from actual payment methods
                backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Invoice Status Chart
    new Chart(document.getElementById('invoiceStatusChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(collect($stats['by_status'] ?? [])->map(function($status) {
                if($status['status'] === 'paid') return 'پرداخت شوی';
                if($status['status'] === 'pending') return 'معلق';
                if($status['status'] === 'overdue') return 'معوق';
                return ucfirst($status['status']);
            })->toArray()) !!},
            datasets: [{
                data: {!! json_encode(collect($stats['by_status'] ?? [])->pluck('count')->toArray()) !!},
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#6b7280']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>