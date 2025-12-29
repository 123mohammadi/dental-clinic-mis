@extends('layouts.app')

@section('title', __('Doctor Details'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $doctor->user->name }}</h1>
                    <p class="mt-2 text-gray-600">{{ $doctor->doctor_id }} - {{ $doctor->primary_specialization ?? 'General Dentist' }}</p>
                </div>
                <div class="flex gap-2">
                    @can('update', $doctor)
                        <a href="{{ route('doctors.edit', $doctor) }}"
                           class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                            Edit Profile
                        </a>
                    @endcan
                    <a href="{{ route('doctors.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Appointments</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_appointments'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Treatments</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_treatments'] }}</p>
                    </div>
                </div>
            </div>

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

        <!-- Doctor Information -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Basic Information -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Basic Information</h2>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            @if($doctor->user->profile_photo)
                                <img src="{{ asset('storage/'.$doctor->user->profile_photo) }}"
                                     alt="{{ $doctor->user->name }}"
                                     class="h-16 w-16 rounded-full object-cover mr-4">
                            @else
                                <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center mr-4">
                                    <span class="text-xl font-medium text-gray-600">{{ substr($doctor->user->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div>
                                <p class="font-medium text-gray-900">{{ $doctor->user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $doctor->user->email }}</p>
                            </div>
                        </div>

                        <div class="border-t pt-4 space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Doctor ID:</span>
                                <span class="text-sm font-medium">{{ $doctor->doctor_id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Gender:</span>
                                <span class="text-sm font-medium">{{ ucfirst($doctor->gender ?? 'Not set') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Date of Birth:</span>
                                <span class="text-sm font-medium">{{ $doctor->date_of_birth ? $doctor->date_of_birth->format('M j, Y') : 'Not set' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Phone:</span>
                                <span class="text-sm font-medium">{{ $doctor->user->phone ?? 'Not set' }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">WhatsApp:</span>
                                @if($doctor->whatsapp_number)
                                    <a href="{{ $doctor->getWhatsAppUrl() }}" target="_blank"
                                       class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full hover:bg-green-200 transition-colors">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                        </svg>
                                        {{ $doctor->whatsapp_number }}
                                    </a>
                                @else
                                    <span class="text-sm font-medium text-gray-400">Not set</span>
                                @endif
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Hire Date:</span>
                                <span class="text-sm font-medium">{{ $doctor->hire_date ? $doctor->hire_date->format('M j, Y') : 'Not set' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Professional Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Specialization</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Primary:</span>
                                    <span class="text-sm font-medium">{{ $doctor->primary_specialization ?? 'Not set' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Level:</span>
                                    <span class="text-sm font-medium">{{ ucfirst($doctor->specialization_level ?? 'junior') }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Working Hours</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Start Time:</span>
                                    <span class="text-sm font-medium">{{ $doctor->start_time ?? 'Not set' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">End Time:</span>
                                    <span class="text-sm font-medium">{{ $doctor->end_time ?? 'Not set' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Emergency Available:</span>
                                    <span class="text-sm font-medium">{{ $doctor->emergency_availability ? 'Yes' : 'No' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Salary Information -->
                @if($doctor->salary)
                <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-900">Salary Information</h2>
                        @can('update', $doctor->salary)
                        <a href="{{ route('salaries.edit', $doctor->salary) }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200">
                            Edit Salary
                        </a>
                        @endcan
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Salary Configuration</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Salary Type:</span>
                                    <span class="text-sm font-medium">{{ ucfirst(str_replace('_', ' ', $doctor->salary->salary_type)) }}</span>
                                </div>
                                @if($doctor->salary->base_salary)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Base Salary:</span>
                                    <span class="text-sm font-medium">${{ number_format($doctor->salary->base_salary, 2) }}</span>
                                </div>
                                @endif
                                @if($doctor->salary->commission_percentage)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Commission:</span>
                                    <span class="text-sm font-medium">{{ $doctor->salary->commission_percentage }}%</span>
                                </div>
                                @endif
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Working Days/Week:</span>
                                    <span class="text-sm font-medium">{{ $doctor->salary->working_days_per_week }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Daily Hours:</span>
                                    <span class="text-sm font-medium">{{ $doctor->salary->daily_working_hours }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Overtime Rate:</span>
                                    <span class="text-sm font-medium">{{ $doctor->salary->overtime_rate }}x</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Contract Details</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Start Date:</span>
                                    <span class="text-sm font-medium">{{ $doctor->salary->contract_start_date ? $doctor->salary->contract_start_date->format('M j, Y') : 'Not set' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">End Date:</span>
                                    <span class="text-sm font-medium">{{ $doctor->salary->contract_end_date ? $doctor->salary->contract_end_date->format('M j, Y') : 'Not set' }}</span>
                                </div>
                            </div>

                            @if($doctor->salary?->procedures->count() > 0)
                            <h3 class="text-lg font-semibold text-gray-900 mb-3 mt-6">Procedure Earnings</h3>
                            <div class="space-y-2">
                                @foreach($doctor->salary->procedures as $procedure)
                                <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                    <span class="text-sm text-gray-600">{{ $procedure->procedure_name }}</span>
                                    <span class="text-sm font-medium">
                                        @if($procedure->share_type === 'percentage')
                                            {{ $procedure->doctor_share }}% of ${{ number_format($procedure->price, 2) }}
                                        @else
                                            ${{ number_format($procedure->doctor_share, 2) }}
                                        @endif
                                    </span>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Salary Calculations -->
                    @if($doctor->salary?->calculations->count() > 0)
                    <div class="border-t pt-4 mt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Recent Salary Calculations</h3>
                        <div class="space-y-2">
                            @foreach($doctor->salary->calculations as $calculation)
                            <div class="flex justify-between items-center p-3 border border-gray-200 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $calculation->month->format('F Y') }}</p>
                                    <p class="text-sm text-gray-600">Net Salary: ${{ number_format($calculation->net_salary, 2) }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        @if($calculation->locked) bg-green-100 text-green-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ $calculation->locked ? 'Approved' : 'Pending' }}
                                    </span>
                                    @if($calculation->payments->count() > 0)
                                    <p class="text-xs text-gray-500 mt-1">{{ $calculation->payments->where('status', 'paid')->count() }}/{{ $calculation->payments->count() }} paid</p>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('salary-reports.doctor', $doctor) }}"
                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View full salary history →
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
                @else
                <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
                    <div class="text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No Salary Configuration</h3>
                        <p class="mt-1 text-sm text-gray-500">Salary information has not been set up for this doctor.</p>
                        @can('create', \App\Models\DoctorSalary::class)
                        <div class="mt-6">
                            <a href="{{ route('salaries.create') }}?doctor_id={{ $doctor->id }}"
                               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                Set Up Salary
                            </a>
                        </div>
                        @endcan
                    </div>
                </div>
                @endif

                <!-- Recent Activity -->
                <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Activity</h2>

                    <div class="space-y-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Recent Appointments</h3>
                            @if($doctor->appointments->count() > 0)
                                <div class="space-y-2">
                                    @foreach($doctor->appointments->take(5) as $appointment)
                                        <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $appointment->patient->name }}</p>
                                                <p class="text-sm text-gray-600">{{ $appointment->appointment_date->format('M j, Y') }} at {{ $appointment->appointment_time }}</p>
                                            </div>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                                @if($appointment->status == 'confirmed') bg-green-100 text-green-800
                                                @elseif($appointment->status == 'pending') bg-yellow-100 text-yellow-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($appointment->status) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500">No recent appointments.</p>
                            @endif
                        </div>

                        <div class="border-t pt-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Recent Treatments</h3>
                            @if($doctor->treatments->count() > 0)
                                <div class="space-y-2">
                                    @foreach($doctor->treatments->take(5) as $treatment)
                                        <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $treatment->patient->name }}</p>
                                                <p class="text-sm text-gray-600">{{ $treatment->treatmentType->name ?? 'Treatment' }} - {{ $treatment->treatment_date->format('M j, Y') }}</p>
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
                                <p class="text-gray-500">No recent treatments.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection