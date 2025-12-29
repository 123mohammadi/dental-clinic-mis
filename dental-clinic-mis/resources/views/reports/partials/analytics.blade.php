<!-- Analytics Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د ټریټمنټ رجحان</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ collect($treatmentTrends ?? [])->sum('count') }}</p>
        <p class="text-sm text-gray-500">ټول ټریټمنټونه</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">عاید رجحان</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ number_format(collect($revenueTrends ?? [])->sum('revenue'), 2) }} AFN</p>
        <p class="text-sm text-gray-500">ټول عاید</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د ډاکټرانو کارکردګي</h3>
        <p class="text-3xl font-bold text-purple-600 mt-2">{{ $doctorPerformance ? $doctorPerformance->count() : 0 }}</p>
        <p class="text-sm text-gray-500">فعال ډاکټران</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د مریضانو ډیموګرافي</h3>
        <p class="text-3xl font-bold text-orange-600 mt-2">{{ collect($patientDemographics['by_age_group'] ?? [])->sum() }}</p>
        <p class="text-sm text-gray-500">ټول مریضان</p>
    </div>
</div>

<!-- Trend Charts -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د ټریټمنټ رجحان</h3>
        <canvas id="treatmentTrendChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د عاید رجحان</h3>
        <canvas id="revenueTrendChart" height="200"></canvas>
    </div>
</div>

<!-- Doctor Performance -->
<div class="bg-white shadow rounded-lg p-6 mb-8">
    <h3 class="text-xl font-semibold mb-4">د ډاکټرانو کارکردګي</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ډاکټر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ټریټمنټونه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عاید</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">اوسط عاید</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($doctorPerformance ?? [] as $doctor)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $doctor['name'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $doctor['treatments_count'] }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">{{ number_format($doctor['revenue'], 2) }} AFN</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($doctor['treatments_count'] > 0)
                            {{ number_format($doctor['revenue'] / $doctor['treatments_count'], 2) }} AFN
                        @else
                            0 AFN
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">هیڅ ډاکټر نه دی موندل شوی</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Patient Demographics Analysis -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د عمر ګروپونه</h3>
        <canvas id="ageGroupChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د مریضانو موقعیت</h3>
        <div class="space-y-3">
            @forelse(collect($patientDemographics['by_location'] ?? [])->take(10) as $item)
            <div class="flex justify-between items-center">
                <span class="text-sm">{{ $item->address ?: 'نامعلوم' }}</span>
                <div class="flex items-center">
                    <div class="w-20 bg-gray-200 rounded-full h-2 mr-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ (collect($patientDemographics['by_location'] ?? [])->max('count') > 0 ? ($item->count / collect($patientDemographics['by_location'] ?? [])->max('count')) * 100 : 0) }}%"></div>
                    </div>
                    <span class="text-sm font-medium">{{ $item->count }}</span>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-500 py-4">هیڅ معلومات نه دي</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Key Insights -->
<div class="bg-white shadow rounded-lg p-6 mb-8">
    <h3 class="text-xl font-semibold mb-4">کلیدي څرګندونې</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h4 class="font-medium text-gray-900 mb-2">تر ټولو غوره ډاکټر</h4>
            @if($doctorPerformance && $doctorPerformance->isNotEmpty())
                <p class="text-sm text-gray-600">{{ $doctorPerformance->sortByDesc('revenue')->first()['name'] }}</p>
                <p class="text-sm font-medium text-green-600">{{ number_format($doctorPerformance->sortByDesc('revenue')->first()['revenue'], 2) }} AFN عاید</p>
            @else
                <p class="text-sm text-gray-500">معلومات نه دي</p>
            @endif
        </div>
        <div>
            <h4 class="font-medium text-gray-900 mb-2">تر ټولو فعال عمر ګروپ</h4>
            @if(isset($patientDemographics['by_age_group']) && !empty($patientDemographics['by_age_group']))
                <p class="text-sm text-gray-600">{{ collect($patientDemographics['by_age_group'])->sortDesc()->keys()->first() }}</p>
                <p class="text-sm font-medium text-blue-600">{{ collect($patientDemographics['by_age_group'])->sortDesc()->first() }} مریضان</p>
            @else
                <p class="text-sm text-gray-500">معلومات نه دي</p>
            @endif
        </div>
        <div>
            <h4 class="font-medium text-gray-900 mb-2">اوسط عاید په ټریټمنټ</h4>
            @php
                $totalTreatments = collect($treatmentTrends ?? [])->sum('count');
                $totalRevenue = collect($revenueTrends ?? [])->sum('revenue');
            @endphp
            @if($totalTreatments > 0)
                <p class="text-sm font-medium text-green-600">{{ number_format($totalRevenue / $totalTreatments, 2) }} AFN</p>
            @else
                <p class="text-sm text-gray-500">معلومات نه دي</p>
            @endif
        </div>
        <div>
            <h4 class="font-medium text-gray-900 mb-2">د مریضانو ویش</h4>
            @if(isset($patientDemographics['male_patients']) && isset($patientDemographics['female_patients']))
                <p class="text-sm text-gray-600">نارینه: {{ $patientDemographics['male_patients'] }}</p>
                <p class="text-sm text-gray-600">ښځینه: {{ $patientDemographics['female_patients'] }}</p>
            @else
                <p class="text-sm text-gray-500">معلومات نه دي</p>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Treatment Trend Chart
    new Chart(document.getElementById('treatmentTrendChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode(collect($treatmentTrends ?? [])->pluck('date')->toArray()) !!},
            datasets: [{
                label: 'ټریټمنټونه',
                data: {!! json_encode(collect($treatmentTrends ?? [])->pluck('count')->toArray()) !!},
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Revenue Trend Chart
    new Chart(document.getElementById('revenueTrendChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode(collect($revenueTrends ?? [])->pluck('date')->toArray()) !!},
            datasets: [{
                label: 'عاید (AFN)',
                data: {!! json_encode(collect($revenueTrends ?? [])->pluck('revenue')->toArray()) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Age Group Chart
    new Chart(document.getElementById('ageGroupChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($patientDemographics['by_age_group'] ?? [])) !!},
            datasets: [{
                label: 'شمیر',
                data: {!! json_encode(array_values($patientDemographics['by_age_group'] ?? [])) !!},
                backgroundColor: '#f59e0b'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>