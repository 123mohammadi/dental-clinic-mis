<!-- Appointment Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټول ټایمنټونه</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">مهم</h3>
        <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['scheduled'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">بشپړ</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['completed'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">لغو شوی</h3>
        <p class="text-3xl font-bold text-red-600 mt-2">{{ $stats['cancelled'] }}</p>
    </div>
</div>

<!-- Additional Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">نه حاضر</h3>
        <p class="text-3xl font-bold text-gray-600 mt-2">{{ $stats['no_show'] }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د بشپړتیا نرخ</h3>
        <p class="text-3xl font-bold text-indigo-600 mt-2">
            @if($stats['total'] > 0)
                {{ round(($stats['completed'] / $stats['total']) * 100, 1) }}%
            @else
                0%
            @endif
        </p>
    </div>
</div>

<!-- Appointment Status Chart -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د ټایمنټونو حالت</h3>
        <canvas id="appointmentStatusChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د وخت په اساس ټایمنټونه</h3>
        <canvas id="appointmentTimeChart" height="200"></canvas>
    </div>
</div>

<!-- Appointments Table -->
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-xl font-semibold">د ټایمنټونو لیست</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">آی ډي</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نیټه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مریض</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ډاکټر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د ټریټمنټ ډول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حالت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">یادښتونه</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($appointments ?? [] as $appointment)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $appointment->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $appointment->appointment_date }}<br>
                        <small class="text-gray-500">{{ $appointment->start_time }} - {{ $appointment->end_time }}</small>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $appointment->patient->name }}<br>
                        <small class="text-gray-500">{{ $appointment->patient->phone }}</small>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $appointment->doctor->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $appointment->treatmentType?->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($appointment->status === 'completed') bg-green-100 text-green-800
                            @elseif($appointment->status === 'scheduled') bg-yellow-100 text-yellow-800
                            @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            @if($appointment->status === 'completed') بشپړ
                            @elseif($appointment->status === 'scheduled') مهم
                            @elseif($appointment->status === 'cancelled') لغو شوی
                            @elseif($appointment->status === 'no_show') نه حاضر
                            @else {{ ucfirst($appointment->status) }}
                            @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $appointment->notes ?? 'N/A' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">هیڅ ټایمنټ نه دی موندل شوی</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($appointments) && $appointments->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $appointments->links() }}
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Appointment Status Chart
    new Chart(document.getElementById('appointmentStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['مهم', 'بشپړ', 'لغو شوی', 'نه حاضر'],
            datasets: [{
                data: [
                    {{ $stats['scheduled'] }},
                    {{ $stats['completed'] }},
                    {{ $stats['cancelled'] }},
                    {{ $stats['no_show'] }}
                ],
                backgroundColor: ['#f59e0b', '#10b981', '#ef4444', '#6b7280']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Appointment Time Distribution (Mock data - you can enhance this)
    new Chart(document.getElementById('appointmentTimeChart'), {
        type: 'bar',
        data: {
            labels: ['۸:۰۰-۱۰:۰۰', '۱۰:۰۰-۱۲:۰۰', '۱۲:۰۰-۲:۰۰', '۲:۰۰-۴:۰۰', '۴:۰۰-۶:۰۰'],
            datasets: [{
                label: 'ټایمنټونه',
                data: [5, 12, 8, 15, 6], // This should be calculated from actual data
                backgroundColor: '#3b82f6'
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