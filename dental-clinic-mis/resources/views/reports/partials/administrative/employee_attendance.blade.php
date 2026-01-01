<!-- Employee Attendance Report -->
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">د کارکوونکو حاضري راپور</h2>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-50 p-6 rounded-lg">
            <div class="text-2xl font-bold text-blue-600">{{ $stats['total_employees'] }}</div>
            <div class="text-sm text-blue-600">مجموعي کارکوونکي</div>
        </div>
        <div class="bg-green-50 p-6 rounded-lg">
            <div class="text-2xl font-bold text-green-600">{{ $stats['present_days'] }}</div>
            <div class="text-sm text-green-600">حاضري ورځې</div>
        </div>
        <div class="bg-yellow-50 p-6 rounded-lg">
            <div class="text-2xl font-bold text-yellow-600">{{ $stats['absent_days'] }}</div>
            <div class="text-sm text-yellow-600">غایب ورځې</div>
        </div>
        <div class="bg-red-50 p-6 rounded-lg">
            <div class="text-2xl font-bold text-red-600">{{ $stats['leave_days'] }}</div>
            <div class="text-sm text-red-600">رخصتي ورځې</div>
        </div>
    </div>

    <!-- Employee Attendance Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">کارکوونکی</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">رول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مجموعي ورځې</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حاضر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">غایب</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">رخصتي</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د حاضري نرخ</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($stats['by_employee'] as $employee)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $employee['name'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $employee['role'] == 'doctor' ? 'ډاکټر' : 'رسپشن' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $employee['total_days'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">
                            {{ $employee['present'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">
                            {{ $employee['absent'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-yellow-600">
                            {{ $employee['leave'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $employee['attendance_rate'] >= 80 ? 'bg-green-100 text-green-800' :
                                   ($employee['attendance_rate'] >= 60 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ number_format($employee['attendance_rate'], 1) }}%
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            هیڅ معلومات نشته
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>