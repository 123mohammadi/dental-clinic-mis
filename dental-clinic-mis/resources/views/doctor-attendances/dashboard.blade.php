@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">

    <div class="bg-white rounded-lg shadow-md p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">My Attendance Dashboard</h1>

        <!-- Today's Attendance -->

        @if($todayAttendance)

            <div class="mb-6 bg-blue-50 p-4 rounded-lg">

                <h2 class="text-lg font-semibold text-blue-800 mb-2">Today's Attendance</h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div>

                        <span class="text-sm text-blue-600">Check In:</span>

                        <span class="font-medium">
                            @if($todayAttendance->check_in)
                                @if(is_string($todayAttendance->check_in))
                                    {{ $todayAttendance->check_in }}
                                @else
                                    {{ $todayAttendance->check_in->format('H:i') }}
                                @endif
                            @else
                                Not checked in
                            @endif
                        </span>

                    </div>

                    <div>

                        <span class="text-sm text-blue-600">Check Out:</span>

                        <span class="font-medium">
                            @if($todayAttendance->check_out)
                                @if(is_string($todayAttendance->check_out))
                                    {{ $todayAttendance->check_out }}
                                @else
                                    {{ $todayAttendance->check_out->format('H:i') }}
                                @endif
                            @else
                                Not checked out
                            @endif
                        </span>

                    </div>

                    <div>

                        <span class="text-sm text-blue-600">Status:</span>

                        <span class="font-medium">{{ ucfirst($todayAttendance->status) }}</span>

                    </div>

                    <div>

                        <span class="text-sm text-blue-600">Late Minutes:</span>

                        <span class="font-medium">{{ $todayAttendance->late_minutes }}</span>

                    </div>

                </div>

            </div>

        @else

            <div class="mb-6 bg-yellow-50 p-4 rounded-lg">

                <p class="text-yellow-800">No attendance record for today.</p>

            </div>

        @endif

        <!-- Check In/Out Buttons -->

        <div class="mb-6 flex gap-4">

            <button id="checkInBtn" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded" onclick="checkIn()">

                Check In

            </button>

            <button id="checkOutBtn" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="checkOut()">

                Check Out

            </button>

        </div>

        <!-- Monthly Stats -->

        <div class="mb-6">

            <h2 class="text-lg font-semibold text-gray-800 mb-4">Monthly Statistics ({{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }})</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                <div class="bg-green-50 p-4 rounded-lg">

                    <div class="text-2xl font-bold text-green-600">{{ $stats['present_days'] }}</div>

                    <div class="text-sm text-green-800">Present Days</div>

                </div>

                <div class="bg-red-50 p-4 rounded-lg">

                    <div class="text-2xl font-bold text-red-600">{{ $stats['absent_days'] }}</div>

                    <div class="text-sm text-red-800">Absent Days</div>

                </div>

                <div class="bg-yellow-50 p-4 rounded-lg">

                    <div class="text-2xl font-bold text-yellow-600">{{ $stats['leave_days'] }}</div>

                    <div class="text-sm text-yellow-800">Leave Days</div>

                </div>

                <div class="bg-blue-50 p-4 rounded-lg">

                    <div class="text-2xl font-bold text-blue-600">{{ $stats['total_late_minutes'] }}</div>

                    <div class="text-sm text-blue-800">Total Late Minutes</div>

                </div>

            </div>

            <div class="mt-4 bg-purple-50 p-4 rounded-lg">

                <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['average_working_hours'], 1) }}</div>

                <div class="text-sm text-purple-800">Average Working Hours</div>

            </div>

        </div>

        <!-- Monthly Attendance -->

        <div>

            <h2 class="text-lg font-semibold text-gray-800 mb-4">Monthly Attendance</h2>

            <div class="overflow-x-auto">

                <table class="min-w-full bg-white">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check In</th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check Out</th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Late Minutes</th>

                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Working Hours</th>

                        </tr>

                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">

                        @forelse($attendances as $attendance)

                            <tr>

                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">

                                    {{ $attendance->date->format('M j, Y') }}

                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                    {{ $attendance->check_in ? $attendance->check_in->format('H:i') : '-' }}

                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                    {{ $attendance->check_out ? $attendance->check_out->format('H:i') : '-' }}

                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">

                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 

                                        @if($attendance->status == 'present') bg-green-100 text-green-800

                                        @elseif($attendance->status == 'absent') bg-red-100 text-red-800

                                        @elseif($attendance->status == 'leave') bg-yellow-100 text-yellow-800

                                        @else bg-gray-100 text-gray-800 @endif">

                                        {{ ucfirst($attendance->status) }}

                                    </span>

                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                    {{ $attendance->late_minutes }}

                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                    {{ $attendance->working_hours }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">

                                    No attendance records found for this month.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

function checkIn() {

    fetch('{{ route("api.doctor-attendances.checkIn") }}', {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN': '{{ csrf_token() }}'

        },

        body: JSON.stringify({

            doctor_id: {{ Auth::user()->doctor->id }}

        })

    })

    .then(response => response.json())

    .then(data => {

        alert(data.message);

        location.reload();

    })

    .catch(error => {

        alert('Error checking in');

    });

}

function checkOut() {

    fetch('{{ route("api.doctor-attendances.checkOut") }}', {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN': '{{ csrf_token() }}'

        },

        body: JSON.stringify({

            doctor_id: {{ Auth::user()->doctor->id }}

        })

    })

    .then(response => response.json())

    .then(data => {

        alert(data.message);

        location.reload();

    })

    .catch(error => {

        alert('Error checking out');

    });

}

</script>

@endsection