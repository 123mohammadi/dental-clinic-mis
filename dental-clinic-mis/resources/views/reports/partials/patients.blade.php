<!-- Patient Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">ټول مریضان</h3>
        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalPatients }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">فعال مریضان</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ $activePatients }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">غیر فعال مریضان</h3>
        <p class="text-3xl font-bold text-red-600 mt-2">{{ $inactivePatients }}</p>
    </div>
    <div class="bg-white shadow rounded-lg p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-700">مریضان په دې موده کې</h3>
        <p class="text-3xl font-bold text-purple-600 mt-2">{{ $totalPatients }}</p>
    </div>
</div>

<!-- Patient Demographics Chart -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د مریضانو ډیموګرافي</h3>
        <canvas id="patientGenderChart" height="200"></canvas>
    </div>
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-xl font-semibold mb-4">د عمر ګروپونه</h3>
        <canvas id="patientAgeChart" height="200"></canvas>
    </div>
</div>

<!-- Patients Table -->
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-xl font-semibold">د مریضانو لیست</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">آی ډي</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نوم</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تلفن</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ایمیل</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حالت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ټایمنټونه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ټریټمنټونه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د ثبت نیټه</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($patients ?? [] as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $patient->patient_id ?? $patient->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo e($patient->name); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $patient->phone }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $patient->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $patient->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $patient->status === 'active' ? 'فعال' : 'غیر فعال' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $patient->appointments->count() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $patient->treatments->count() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $patient->created_at->format('Y-m-d') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">هیڅ مریض نه دی موندل شوی</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if(isset($patients) && $patients->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $patients->links() }}
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Patient Gender Chart
    new Chart(document.getElementById('patientGenderChart'), {
        type: 'pie',
        data: {
            labels: ['نارینه', 'ښځینه'],
            datasets: [{
                data: [
                    {!! $patientDemographics['male_patients'] ?? 0 !!},
                    {!! $patientDemographics['female_patients'] ?? 0 !!}
                ],
                backgroundColor: ['#3b82f6', '#f59e0b']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Patient Age Groups Chart
    new Chart(document.getElementById('patientAgeChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($patientDemographics['by_age_group'] ?? [])) !!},
            datasets: [{
                label: 'شمیر',
                data: {!! json_encode(array_values($patientDemographics['by_age_group'] ?? [])) !!},
                backgroundColor: '#10b981'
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