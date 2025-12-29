@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">

    <div class="bg-white rounded-lg shadow-md p-6">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold text-gray-800">Doctor Attendance Reports</h1>

            <a href="{{ route('doctor-attendances.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">

                Back to Attendances

            </a>

        </div>

        <!-- Filters -->

        <div class="mb-6 bg-gray-50 p-4 rounded-lg">

            <form method="GET" class="flex flex-wrap gap-4">

                <div>

                    <label class="block text-sm font-medium text-gray-700">Doctor</label>

                    <select name="doctor_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">

                        <option value="">All Doctors</option>

                        @foreach($doctors as $doctor)

                            <option value="{{ $doctor->id }}" {{ $doctorId == $doctor->id ? 'selected' : '' }}>{{ $doctor->user->name }}</option>

                        @endforeach

                    </select>

                </div>

                <div>

                    <label class="block text-sm font-medium text-gray-700">Month</label>

                    <select name="month" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">

                        @for($m = 1; $m <= 12; $m++)

                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>

                        @endfor

                    </select>

                </div>

                <div>

                    <label class="block text-sm font-medium text-gray-700">Year</label>

                    <select name="year" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">

                        @for($y = date('Y') - 2; $y <= date('Y'); $y++)

                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>

                        @endfor

                    </select>

                </div>

                <div class="flex items-end">

                    <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">

                        Filter

                    </button>

                </div>

            </form>

        </div>

        <!-- Statistics -->

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">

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

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            <div class="bg-purple-50 p-4 rounded-lg">

                <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['average_working_hours'], 1) }}</div>

                <div class="text-sm text-purple-800">Average Working Hours</div>

            </div>

            <div class="bg-indigo-50 p-4 rounded-lg">

                <div class="text-2xl font-bold text-indigo-600">{{ $stats['total_days'] }}</div>

                <div class="text-sm text-indigo-800">Total Days</div>

            </div>

        </div>

        <!-- Attendances Table -->

        <div class="overflow-x-auto">

            <table class="min-w-full bg-white">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doctor</th>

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

                                {{ $attendance->doctor->user->name }}

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                {{ $attendance->date->format('M j, Y') }}

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                @if($attendance->check_in)
                                    @if(is_string($attendance->check_in))
                                        {{ $attendance->check_in }}
                                    @else
                                        {{ $attendance->check_in->format('H:i') }}
                                    @endif
                                @else
                                    -
                                @endif

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                @if($attendance->check_out)
                                    @if(is_string($attendance->check_out))
                                        {{ $attendance->check_out }}
                                    @else
                                        {{ $attendance->check_out->format('H:i') }}
                                    @endif
                                @else
                                    -
                                @endif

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

                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">

                                No attendance records found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection