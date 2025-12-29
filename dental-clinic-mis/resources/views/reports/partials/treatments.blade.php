<!-- Treatment Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټول ټریټمنټونه</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټول لګښت</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ number_format($stats['total_cost'], 2) }} AFN</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">اوسط لګښت</h3>
        <p class="text-3xl font-bold text-purple-600 mt-2">
            @if($stats['total'] > 0)
                {{ number_format($stats['total_cost'] / $stats['total'], 2) }} AFN
            @else
                0 AFN
            @endif
        </p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د ډاکټرانو شمیر</h3>
        <p class="text-3xl font-bold text-orange-600 mt-2">{{ $doctorPerformance ? $doctorPerformance->count() : 0 }}</p>
    </div>
</div>

<!-- Treatment Types Chart -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د ټریټمنټ ډولونه</h3>
        <canvas id="treatmentTypesChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د ډاکټرانو کارکردګي</h3>
        <canvas id="doctorPerformanceChart" height="200"></canvas>
    </div>
</div>

<!-- Treatments Table -->
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-xl font-semibold">د ټریټمنټونو لیست</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">آی ډي</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مریض</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ډاکټر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د ټریټمنټ ډول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">لګښت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د ټایمنټ نیټه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حالت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">یادښتونه</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($treatments ?? [] as $treatment)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $treatment->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $treatment->patient->name }}<br>
                        <small class="text-gray-500">{{ $treatment->patient->phone }}</small>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $treatment->doctor->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $treatment->treatmentType->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">{{ number_format($treatment->cost, 2) }} AFN</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $treatment->appointment?->appointment_date ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            بشپړ
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $treatment->notes ?? 'N/A' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">هیڅ ټریټمنټ نه دی موندل شوی</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($treatments) && $treatments->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $treatments->links() }}
    </div>
    @endif
</div>

<!-- Treatment Types Breakdown -->
@if(isset($stats['by_type']) && $stats['by_type']->count() > 0)
<div class="mt-8 bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-xl font-semibold">د ټریټمنټ ډولونو تجزیه</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د ټریټمنټ ډول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شمیر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ټول عاید</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">اوسط لګښت</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($stats['by_type'] as $type)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $type['type_name'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $type['count'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">{{ number_format($type['revenue'], 2) }} AFN</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($type['count'] > 0)
                            {{ number_format($type['revenue'] / $type['count'], 2) }} AFN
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
    // Treatment Types Chart
    new Chart(document.getElementById('treatmentTypesChart'), {
        type: 'pie',
        data: {
            labels: {!! json_encode(collect($stats['by_type'] ?? [])->pluck('type_name')->toArray()) !!},
            datasets: [{
                data: {!! json_encode(collect($stats['by_type'] ?? [])->pluck('count')->toArray()) !!},
                backgroundColor: ['#f59e0b','#10b981','#3b82f6','#ef4444','#8b5cf6','#06b6d4','#84cc16','#f97316']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Doctor Performance Chart
    new Chart(document.getElementById('doctorPerformanceChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(collect($doctorPerformance ?? [])->pluck('name')->toArray()) !!},
            datasets: [{
                label: 'ټریټمنټونه',
                data: {!! json_encode(collect($doctorPerformance ?? [])->pluck('treatments_count')->toArray()) !!},
                backgroundColor: '#3b82f6',
                yAxisID: 'y'
            }, {
                label: 'عاید (AFN)',
                data: {!! json_encode(collect($doctorPerformance ?? [])->pluck('revenue')->toArray()) !!},
                backgroundColor: '#10b981',
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'ټریټمنټونه'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'عاید (AFN)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    }
                }
            }
        }
    });
</script>