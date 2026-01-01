<!-- Profit & Loss Report -->
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">د ګټې او تاوان راپور</h2>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-green-50 p-6 rounded-lg">
            <div class="text-2xl font-bold text-green-600">{{ number_format($summary['total_revenue'], 2) }} AFN</div>
            <div class="text-sm text-green-600">مجموعي عواید</div>
        </div>
        <div class="bg-red-50 p-6 rounded-lg">
            <div class="text-2xl font-bold text-red-600">{{ number_format($summary['total_expenses'], 2) }} AFN</div>
            <div class="text-sm text-red-600">مجموعي مصارف</div>
        </div>
        <div class="bg-blue-50 p-6 rounded-lg">
            <div class="text-2xl font-bold {{ $summary['net_profit'] >= 0 ? 'text-blue-600' : 'text-red-600' }}">
                {{ number_format($summary['net_profit'], 2) }} AFN
            </div>
            <div class="text-sm {{ $summary['net_profit'] >= 0 ? 'text-blue-600' : 'text-red-600' }}">خالص ګټه/تاوان</div>
        </div>
        <div class="bg-purple-50 p-6 rounded-lg">
            <div class="text-2xl font-bold text-purple-600">{{ $summary['profit_margin'] }}%</div>
            <div class="text-sm text-purple-600">د ګټې اندازه</div>
        </div>
    </div>

    <!-- Monthly Breakdown Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">میاشت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عواید (AFN)</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مصارف (AFN)</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ګټه/تاوان (AFN)</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($monthly_breakdown as $month)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $month['period'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">
                            {{ number_format($month['revenue'], 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">
                            {{ number_format($month['expenses'], 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{ $month['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($month['profit'], 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            هیڅ معلومات نشته
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>