@extends('layouts.app')

@section('title', 'بې ځایه ملاقاتونه')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">بې ځایه ملاقاتونه</h1>

        <!-- نوی ملاقات اضافه کړئ بټن -->
        <a href="{{ route('appointments.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
            نوی ملاقات اضافه کړئ 📅
        </a>
    </div>

    <!-- Success Notification -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search and Filters -->
    <form method="GET" class="mb-6 bg-white p-6 rounded-lg shadow">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="لټون د مریض نوم یا ملاقات..."
                        class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <select name="reason" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">ټول علتونه</option>
                    <option value="no_show" {{ request('reason') == 'no_show' ? 'selected' : '' }}>نه راتګ</option>
                    <option value="cancelled" {{ request('reason') == 'cancelled' ? 'selected' : '' }}>لغوه</option>
                    <option value="rescheduled" {{ request('reason') == 'rescheduled' ? 'selected' : '' }}>بیا مهالویش</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex-1">لټون</button>
                <a href="{{ route('patient-engagement.missed-appointments') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">پاکول</a>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">مریض</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">د ملاقات نېټه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">علت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">یادښتونه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عملونه</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($missedAppointments as $appointment)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($appointment->patient->profile_photo)
                                    <img src="{{ asset('storage/' . $appointment->patient->profile_photo) }}" class="h-10 w-10 rounded-full mr-3">
                                @endif
                                <div>
                                    <div class="font-medium">{{ $appointment->patient->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $appointment->patient->phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $appointment->appointment_date->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($appointment->status == 'cancelled') bg-red-100 text-red-800
                                @elseif($appointment->status == 'no_show') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                @if($appointment->status == 'cancelled') لغوه
                                @elseif($appointment->status == 'no_show') نه راتګ
                                @else نور
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $appointment->notes ?? 'هیڅ یادښت نشته' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <button onclick="openRescheduleModal({{ $appointment->id }})" class="text-indigo-600 hover:underline mr-2">بیا مهالویش</button>
                            <a href="{{ route('appointments.show', $appointment) }}" class="text-green-600 hover:underline mr-2">ښودل</a>
                            <a href="{{ route('appointments.edit', $appointment) }}" class="text-yellow-600 hover:underline">تازه کول</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            {{ __('patient-engagement.no_missed_appointments') }}
                            <br>
                            <a href="{{ route('appointments.create') }}" class="text-indigo-600 hover:underline mt-2 inline-block">
                                {{ __('patient-engagement.add_new') }} ملاقات 📅
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $missedAppointments->appends(request()->query())->links() }}
    </div>

    <!-- Reschedule Modal -->
    <div id="rescheduleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden" id="my-modal">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">ملاقات بیاکړئ</h3>
                @include('patient-engagement.missed-appointments._reschedule_form')
            </div>
        </div>
    </div>

    <script>
        function openRescheduleModal(appointmentId) {
            document.getElementById('rescheduleModal').classList.remove('hidden');
            // Set the appointment ID in the form
            document.getElementById('appointment_id').value = appointmentId;
        }

        function closeRescheduleModal() {
            document.getElementById('rescheduleModal').classList.add('hidden');
        }
    </script>
</div>
@endsection