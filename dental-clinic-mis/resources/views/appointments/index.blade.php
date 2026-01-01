@extends('layouts.app')

@section('title', 'اپواینټمنټونه')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ __('Messages.appointments') }}</h1>
        <a href="{{ route('appointments.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
            نوی اپواینټمنټ بک کړئ 📅
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- کیلنڈر -->
    <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
        <div id="calendar"></div>
    </div>

    <!-- فلټر -->
    <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <select name="doctor_id" class="border rounded-lg px-4 py-2 w-full md:w-auto">
                <option value="">ټول ډاکټران</option>
                @foreach($doctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full md:w-auto">فلټر</button>
        </form>
    </div>

    <!-- لیست -->
    <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">مریض</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">ډاکټر</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">نیټه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">وخت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">ډول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">حالت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عملونه</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($appointments as $app)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $app->patient ? $app->patient->name : 'Unknown Patient' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $app->doctor ? $app->doctor->name : 'Unknown Doctor' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $app->appointment_date ? $app->appointment_date->format('Y-m-d') : '' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $app->start_time ? $app->start_time->format('H:i') : '' }} - {{ $app->end_time ? $app->end_time->format('H:i') : '' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ ucfirst(str_replace('_', ' ', $app->appointment_type)) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                {{ $app->status == 'scheduled' ? 'bg-blue-100 text-blue-800' :
                                    ($app->status == 'completed' ? 'bg-green-100 text-green-800' :
                                    ($app->status == 'canceled' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex flex-col space-y-1">
                                <a href="{{ route('appointments.show', $app) }}" class="text-indigo-600 hover:text-indigo-900 flex items-center">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    ښودل
                                </a>
                                @if($app->status === 'scheduled')
                                <a href="{{ route('appointments.edit', $app) }}" class="text-yellow-600 hover:text-yellow-900 flex items-center">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    تازه کول
                                </a>
                                @if(Auth::user()->role === 'doctor' && $app->doctor_id === Auth::id())
                                <a href="{{ route('appointments.markCompleted', $app) }}" class="text-green-600 hover:text-green-900 flex items-center" onclick="return confirm('بشپړ کړئ؟')">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    بشپړ
                                </a>
                                @endif
                                <button type="button"
                                        onclick="openDeleteAppointmentModal({{ $app->id }}, '{{ $app->patient ? $app->patient->name : 'Unknown Patient' }}')"
                                        class="text-red-600 hover:text-red-900 flex items-center">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    لغوه کول
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500 text-lg">
                            هیڅ اپواینټمنټ نشته
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $appointments->links() }}
    </div>
</div>

<!-- Delete Confirmation Modal -->
<x-modal name="delete-appointment-modal" :show="false" maxWidth="md">
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">Are you sure?</h2>
        <p class="mt-2 text-sm text-gray-600">You are about to delete the appointment for <span id="delete-appointment-patient"></span>. This action cannot be undone.</p>
        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'delete-appointment-modal' }))" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                Cancel
            </button>
            <form id="delete-appointment-form" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                    Yes, Delete
                </button>
            </form>
        </div>
    </div>
</x-modal>

<script>
function openDeleteAppointmentModal(id, patientName) {
    document.getElementById('delete-appointment-patient').textContent = patientName;
    document.getElementById('delete-appointment-form').action = '/appointments/' + id;
    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-appointment-modal' }));
}
</script>

@push('scripts')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: @json($events),
                eventClick: function(info) {
                    if (info.event.url) {
                        info.jsEvent.preventDefault();
                        window.location.href = info.event.url;
                    }
                },
                height: 'auto'
            });
            calendar.render();
        });
    </script>
@endpush
@endsection