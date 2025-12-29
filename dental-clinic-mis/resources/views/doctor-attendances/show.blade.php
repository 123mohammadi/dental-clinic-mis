@extends('layouts.app')

@section('title', __('Attendance Details'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Attendance Details</h1>
                    <p class="mt-2 text-gray-600">{{ $attendance->date->format('F j, Y') }} - {{ $attendance->doctor->user->name }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('doctor-attendances.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Back to Attendances
                    </a>
                </div>
            </div>
        </div>

        <!-- Attendance Status Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="p-3 rounded-full
                        @if($attendance->status === 'present') bg-green-100
                        @elseif($attendance->status === 'absent') bg-red-100
                        @elseif($attendance->status === 'late') bg-yellow-100
                        @else bg-gray-100 @endif">
                        <svg class="w-8 h-8
                            @if($attendance->status === 'present') text-green-600
                            @elseif($attendance->status === 'absent') text-red-600
                            @elseif($attendance->status === 'late') text-yellow-600
                            @else text-gray-600 @endif"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h2 class="text-xl font-bold text-gray-900">Status: {{ ucfirst($attendance->status) }}</h2>
                        <p class="text-gray-600">
                            @if($attendance->status === 'present')
                                Doctor was present for the full day
                            @elseif($attendance->status === 'absent')
                                Doctor was absent
                            @elseif($attendance->status === 'late')
                                Doctor arrived late
                            @else
                                Status not specified
                            @endif
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900">{{ $attendance->working_hours }}h</div>
                    <div class="text-sm text-gray-600">Working Hours</div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Doctor Information -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Doctor Information
                </h2>
                <div class="space-y-4">
                    <div class="flex items-center">
                        @if($attendance->doctor->user->profile_photo)
                            <img src="{{ asset('storage/'.$attendance->doctor->user->profile_photo) }}"
                                 alt="{{ $attendance->doctor->user->name }}"
                                 class="h-16 w-16 rounded-full object-cover mr-4">
                        @else
                            <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center mr-4">
                                <span class="text-xl font-medium text-gray-600">{{ substr($attendance->doctor->user->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-900 text-lg">{{ $attendance->doctor->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ $attendance->doctor->user->email }}</p>
                        </div>
                    </div>

                    <div class="border-t pt-4 space-y-3">
                        <div class="flex justify-between items-center py-2">
                            <span class="text-sm font-medium text-gray-600">Doctor ID:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $attendance->doctor->doctor_id }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-sm font-medium text-gray-600">Specialization:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $attendance->doctor->primary_specialization ?? 'General Dentist' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-sm font-medium text-gray-600">Phone:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $attendance->doctor->user->phone ?? 'Not set' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Information -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Attendance Information
                </h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Date</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $attendance->date->format('F j, Y') }}</span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Check In</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">
                                    @if($attendance->check_in)
                                        @if(is_string($attendance->check_in))
                                            {{ $attendance->check_in }}
                                        @else
                                            {{ $attendance->check_in->format('H:i:s') }}
                                        @endif
                                    @else
                                        <span class="text-red-600">Not checked in</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Check Out</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">
                                    @if($attendance->check_out)
                                        @if(is_string($attendance->check_out))
                                            {{ $attendance->check_out }}
                                        @else
                                            {{ $attendance->check_out->format('H:i:s') }}
                                        @endif
                                    @else
                                        <span class="text-red-600">Not checked out</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Late Minutes</span>
                                </div>
                                <span class="text-sm font-semibold
                                    @if($attendance->late_minutes > 0) text-red-600 @else text-green-600 @endif">
                                    {{ $attendance->late_minutes }} min
                                </span>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-600">Working Hours</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900">{{ $attendance->working_hours }} hours</span>
                            </div>
                        </div>

                        @if($attendance->notes)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-gray-600 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <div class="flex-1">
                                    <span class="text-sm font-medium text-gray-600 block">Notes</span>
                                    <span class="text-sm text-gray-900">{{ $attendance->notes }}</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="mt-8 flex justify-center">
            <a href="{{ route('doctor-attendances.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-colors duration-200 font-medium">
                View All Attendances
            </a>
        </div>

    </div>
</div>
@endsection