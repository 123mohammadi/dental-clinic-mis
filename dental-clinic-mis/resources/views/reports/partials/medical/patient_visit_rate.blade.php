<!-- Patient Visit Rate Report -->
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">د ناروغانو د ورتګ نرخ راپور</h2>

    @if(isset($stats))
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-blue-900">ټول اپواینټمنټونه</h3>
                <p class="text-3xl font-bold text-blue-600">{{ $stats['total_appointments'] ?? 0 }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-green-900">بشپړ اپواینټمنټونه</h3>
                <p class="text-3xl font-bold text-green-600">{{ $stats['completed_appointments'] ?? 0 }}</p>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-yellow-900">نه حاضر اپواینټمنټونه</h3>
                <p class="text-3xl font-bold text-yellow-600">{{ $stats['no_show_appointments'] ?? 0 }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-purple-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-purple-900">لغو شوی اپواینټمنټونه</h3>
                <p class="text-3xl font-bold text-purple-600">{{ $stats['cancelled_appointments'] ?? 0 }}</p>
            </div>
            <div class="bg-indigo-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-indigo-900">یونیک ناروغان</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ $stats['unique_patients'] ?? 0 }}</p>
            </div>
            <div class="bg-red-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-red-900">نوی ناروغان</h3>
                <p class="text-3xl font-bold text-red-600">{{ $stats['new_patients'] ?? 0 }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-teal-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-teal-900">د ورتګ نرخ</h3>
                <p class="text-3xl font-bold text-teal-600">{{ number_format(($stats['visit_rate'] ?? 0) * 100, 1) }}%</p>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-orange-900">د نه حاضر نرخ</h3>
                <p class="text-3xl font-bold text-orange-600">{{ number_format(($stats['no_show_rate'] ?? 0) * 100, 1) }}%</p>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-gray-500">د راپور ډیټا نه شته</p>
        </div>
    @endif
</div>