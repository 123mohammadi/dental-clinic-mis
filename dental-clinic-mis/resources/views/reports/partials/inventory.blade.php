<!-- Inventory Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټول تراکنشونه</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total_transactions'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د راغلو توکو مقدار</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['incoming_quantity'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د وتلي توکو مقدار</h3>
        <p class="text-3xl font-bold text-red-600 mt-2">{{ $stats['outgoing_quantity'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د کمو توکو شمیر</h3>
        <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['low_stock_items'] }}</p>
    </div>
</div>

<!-- Additional Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د پای نیټې توکي</h3>
        <p class="text-3xl font-bold text-orange-600 mt-2">{{ $stats['expired_items'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د موجوده توکو ارزښت</h3>
        <p class="text-3xl font-bold text-purple-600 mt-2">{{ number_format($stats['total_inventory_value'], 2) }} AFN</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د موجوده توکو شمیر</h3>
        <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $inventory_count ?? 0 }}</p>
    </div>
</div>

<!-- Inventory Charts -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د تراکنش ډولونه</h3>
        <canvas id="transactionTypeChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د کمو توکو لیست</h3>
        <div class="space-y-2 max-h-48 overflow-y-auto">
            @if($stats['low_stock_items'] > 0)
                @for($i = 0; $i < min(5, $stats['low_stock_items']); $i++)
                <div class="flex justify-between items-center p-2 bg-yellow-50 rounded">
                    <span class="text-sm">توک {{ $i + 1 }}</span>
                    <span class="text-sm font-medium text-yellow-700">کم موجودی</span>
                </div>
                @endfor
                @if($stats['low_stock_items'] > 5)
                <div class="text-center text-sm text-gray-500 mt-2">
                    او {{ $stats['low_stock_items'] - 5 }} نور...
                </div>
                @endif
            @else
                <div class="text-center text-gray-500 py-4">هیڅ کم موجودی توکي نه دي</div>
            @endif
        </div>
    </div>
</div>

<!-- Inventory Transactions Table -->
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-xl font-semibold">د موجوده توکو تراکنشونه</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">آی ډي</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د توکي نوم</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تراکنش ډول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مقدار</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">سابق موجودی</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نوي موجودی</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">کاروونکی</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نیټه</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($transactions ?? [] as $transaction)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $transaction->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $transaction->inventory->item_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($transaction->type === 'incoming') bg-green-100 text-green-800
                            @else bg-blue-100 text-blue-800
                            @endif">
                            {{ $transaction->type === 'incoming' ? 'راغلی' : 'وتلی' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->quantity }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->old_stock }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->new_stock }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->user?->name ?? 'سیستم' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->created_at->format('Y-m-d') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">هیڅ تراکنش نه دی موندل شوی</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($transactions) && $transactions->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $transactions->links() }}
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Transaction Type Chart
    new Chart(document.getElementById('transactionTypeChart'), {
        type: 'doughnut',
        data: {
            labels: ['راغلی', 'وتلی'],
            datasets: [{
                data: [
                    {{ $stats['incoming_quantity'] }},
                    {{ $stats['outgoing_quantity'] }}
                ],
                backgroundColor: ['#10b981', '#ef4444']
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