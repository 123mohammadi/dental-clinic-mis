@extends('layouts.app')

@section('title', __('Doctor Dashboard'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('Doctor Dashboard') }}</h1>
                    <p class="mt-2 text-gray-600">{{ __('Welcome back, Dr. ' . $doctor->user->name) }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('doctor.dashboard') }}"
                       class="bg-clinic-600 hover:bg-clinic-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Refresh
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Today's Appointments -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Today's Appointments</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['today_appointments'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Week Appointments -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">This Week</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['week_appointments'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Patients -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Patients</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_patients'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Pending Follow-ups -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-yellow-100 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Pending Follow-ups</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_followups'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Appointments -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Today's Appointments</h2>
            @if($todayAppointments->count() > 0)
                <div class="space-y-4">
                    @foreach($todayAppointments as $appointment)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                            <div class="flex items-center">
                                @if($appointment->patient->profile_photo)
                                    <img src="{{ asset('storage/'.$appointment->patient->profile_photo) }}"
                                         alt="{{ $appointment->patient->name }}"
                                         class="h-10 w-10 rounded-full object-cover mr-4">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center mr-4">
                                        <span class="text-sm font-medium text-gray-600">{{ substr($appointment->patient->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-medium text-gray-900">{{ $appointment->patient->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $appointment->appointment_time }} - {{ $appointment->type }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @if($appointment->status == 'confirmed') bg-green-100 text-green-800
                                    @elseif($appointment->status == 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                                <a href="{{ route('appointments.show', $appointment) }}"
                                   class="text-clinic-600 hover:text-clinic-900 text-sm">View</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No appointments scheduled for today.</p>
            @endif
        </div>

        <!-- Recent Treatments & Pending Follow-ups -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Treatments -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Treatments</h2>
                @if($recentTreatments->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentTreatments as $treatment)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $treatment->patient->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $treatment->treatmentType->name ?? 'Treatment' }}</p>
                                    <p class="text-xs text-gray-500">{{ $treatment->treatment_date->format('M j, Y') }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @if($treatment->status == 'completed') bg-green-100 text-green-800
                                    @elseif($treatment->status == 'in_progress') bg-blue-100 text-blue-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $treatment->status)) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No recent treatments.</p>
                @endif
            </div>

            <!-- Pending Follow-ups -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Pending Follow-ups</h2>
                @if($pendingFollowups->count() > 0)
                    <div class="space-y-4">
                        @foreach($pendingFollowups as $followup)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $followup->treatment->patient->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $followup->treatment->treatmentType->name ?? 'Treatment' }}</p>
                                    <p class="text-xs text-gray-500">Due: {{ $followup->follow_up_date->format('M j, Y') }}</p>
                                </div>
                                <a href="{{ route('patient-engagement.follow-ups.show', $followup) }}"
                                   class="text-clinic-600 hover:text-clinic-900 text-sm">View</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No pending follow-ups.</p>
                @endif
            </div>
        </div>

        <!-- Doctor's Schedule -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Doctor's Schedule</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-4">
                @php
                    $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                    $dayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                @endphp
                @foreach($days as $index => $day)
                    <div class="text-center p-4 border border-gray-200 rounded-lg">
                        <h3 class="font-medium text-gray-900">{{ $dayNames[$index] }}</h3>
                        <p class="text-sm text-gray-600 mt-2">
                            @if($doctor->working_hours && isset($doctor->working_hours[$day]))
                                @if($doctor->working_hours[$day]['closed'])
                                    Closed
                                @else
                                    {{ $doctor->working_hours[$day]['open'] }} - {{ $doctor->working_hours[$day]['close'] }}
                                @endif
                            @else
                                Not Set
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('appointments.create') }}"
                   class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="w-8 h-8 text-clinic-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Schedule Appointment</p>
                        <p class="text-sm text-gray-600">Book a new appointment</p>
                    </div>
                </a>

                <a href="{{ route('treatments.index') }}"
                   class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="w-8 h-8 text-clinic-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">View Treatments</p>
                        <p class="text-sm text-gray-600">Manage patient treatments</p>
                    </div>
                </a>

                <a href="{{ route('patient-engagement.follow-ups.create') }}"
                   class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="w-8 h-8 text-clinic-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Add Follow-up</p>
                        <p class="text-sm text-gray-600">Schedule a follow-up</p>
                    </div>
                </a>

                @if($doctor->whatsapp_number)
                <a href="{{ $doctor->getWhatsAppUrl() }}" target="_blank"
                   class="flex items-center p-4 border border-green-200 rounded-lg hover:bg-green-50 transition-colors">
                    <svg class="w-8 h-8 text-green-600 mr-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Contact via WhatsApp</p>
                        <p class="text-sm text-gray-600">Open WhatsApp chat</p>
                    </div>
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection