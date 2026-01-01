<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټول عاید</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">
            {{ number_format($totalRevenue, 2) }} AFN
        </p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">معلق پرداخت</h3>
        <p class="text-3xl font-bold text-red-600 mt-2">
            {{ number_format($pendingPayments, 2) }} AFN
        </p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">نوي مریضان</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $newPatients }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټایمنټونه</h3>
        <p class="text-3xl font-bold text-purple-600 mt-2">{{ $totalAppointments }}</p>
    </div>
</div>

<!-- Additional KPIs -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">بشپړ ټریټمنټونه</h3>
        <p class="text-3xl font-bold text-orange-600 mt-2">{{ $totalTreatments }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">فعال مریضان</h3>
        <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $patientDemographics['active_patients'] ?? 0 }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د کمو توکو شمیر</h3>
        <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['low_stock_items'] ?? 0 }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">د پای نیټې توکي</h3>
        <p class="text-3xl font-bold text-red-600 mt-2">{{ $stats['expired_items'] ?? 0 }}</p>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د میاشتې په اساس عاید</h3>
        <canvas id="revenueChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د ټریټمنټ ډولونه</h3>
        <canvas id="treatmentChart" height="200"></canvas>
    </div>
</div>

<!-- Additional Charts -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د ټایمنټونو حالت</h3>
        <canvas id="appointmentStatusChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د مریضانو ډیموګرافي</h3>
        <canvas id="patientDemographicsChart" height="200"></canvas>
    </div>
</div>

<!-- Recent Activities -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">وروستي ټایمنټونه</h3>
        <div class="space-y-3">
            @forelse($recentAppointments ?? [] as $appointment)
                <div class="flex justify-between items-center border-b pb-2">
                    <div>
                        <p class="font-medium">{{ $appointment->patient ? $appointment->patient->name : 'Unknown Patient' }}</p>
                        <p class="text-sm text-gray-600">{{ $appointment->appointment_date }} - {{ $appointment->doctor ? $appointment->doctor->name : 'Unknown Doctor' }}</p>
                    </div>
                    <span class="px-2 py-1 text-xs rounded {{ $appointment->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ ucfirst($appointment->status) }}
                    </span>
                </div>
            @empty
                <p class="text-gray-500">هیڅ ټایمنټ نه دی موندل شوی</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">وروستي پرداختونه</h3>
        <div class="space-y-3">
            @forelse($recentPayments ?? [] as $payment)
                <div class="flex justify-between items-center border-b pb-2">
                    <div>
                        <p class="font-medium">{{ $payment->patient ? $payment->patient->name : 'Unknown Patient' }}</p>
                        <p class="text-sm text-gray-600">{{ $payment->invoice_date }}</p>
                    </div>
                    <span class="font-medium text-green-600">{{ number_format($payment->total, 2) }} AFN</span>
                </div>
            @empty
                <p class="text-gray-500">هیڅ پرداخت نه دی موندل شوی</p>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Ensure data is in array format
    const revenueByMonth = @json($revenueByMonth ?? []);
    const treatmentsByType = @json($treatmentsByType ?? []);
    const appointmentsByStatus = @json($appointmentsByStatus ?? []);

    // Revenue Chart
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: Object.keys(revenueByMonth),
            datasets: [{
                label: 'عاید (AFN)',
                data: Object.values(revenueByMonth),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            }
        }
    });

    // Treatment Types Chart
    new Chart(document.getElementById('treatmentChart'), {
        type: 'pie',
        data: {
            labels: Object.keys(treatmentsByType),
            datasets: [{
                data: Object.values(treatmentsByType),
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

    // Appointment Status Chart
    new Chart(document.getElementById('appointmentStatusChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(appointmentsByStatus),
            datasets: [{
                label: 'شمیر',
                data: Object.values(appointmentsByStatus),
                backgroundColor: ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Patient Demographics Chart
    new Chart(document.getElementById('patientDemographicsChart'), {
        type: 'doughnut',
        data: {
            labels: ['فعال مریضان', 'غیر فعال مریضان', 'نارینه', 'ښځینه'],
            datasets: [{
                data: JSON.parse('{!! json_encode([
                    $patientDemographics['active_patients'] ?? 0,
                    ($patientDemographics['total_patients'] ?? 0) - ($patientDemographics['active_patients'] ?? 0),
                    $patientDemographics['male_patients'] ?? 0,
                    $patientDemographics['female_patients'] ?? 0
                ]) !!}'),
                backgroundColor: ['#10b981','#ef4444','#3b82f6','#f59e0b']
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