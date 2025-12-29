@props(['doctor'])

<div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 border border-gray-100 transform hover:-translate-y-1">
    <!-- Card Header with Gradient -->
    <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-600 text-white p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-10 rounded-full -ml-12 -mb-12"></div>
        
        <div class="relative flex items-center justify-between">
            <div class="flex items-center space-x-4">
                @if($doctor->user->profile_photo)
                    <div class="relative">
                        <img src="{{ asset('storage/'.$doctor->user->profile_photo) }}"
                             alt="{{ $doctor->user->name }}"
                             class="h-20 w-20 rounded-full object-cover border-4 border-white shadow-xl ring-2 ring-white/50">
                        <div class="absolute bottom-0 right-0 w-6 h-6 bg-green-500 rounded-full border-2 border-white"></div>
                    </div>
                @else
                    <div class="h-20 w-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center border-4 border-white shadow-xl ring-2 ring-white/50">
                        <span class="text-3xl font-bold text-white">{{ substr($doctor->user->name, 0, 1) }}</span>
                    </div>
                @endif
                <div>
                    <h3 class="text-2xl font-bold mb-1">{{ $doctor->user->name }}</h3>
                    <p class="text-indigo-100 text-sm font-medium mb-2">{{ $doctor->doctor_id }} - {{ ucfirst(str_replace('_', ' ', $doctor->primary_specialization ?? 'General Dentist')) }}</p>
                    @if($doctor->user->is_active)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-500/20 text-green-100 border border-green-300/30 backdrop-blur-sm">
                            <span class="w-2 h-2 bg-green-300 rounded-full mr-2 animate-pulse"></span>
                            {{ __('Active') }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-100 border border-red-300/30 backdrop-blur-sm">
                            <span class="w-2 h-2 bg-red-300 rounded-full mr-2"></span>
                            {{ __('Inactive') }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('doctors.show', $doctor) }}"
                   class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center text-sm font-semibold border border-white/30 hover:border-white/50 shadow-lg hover:shadow-xl">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    {{ __('doctors.view_details') }}
                </a>
                @can('update', $doctor)
                    <a href="{{ route('doctors.edit', $doctor) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center text-sm font-semibold shadow-lg hover:shadow-xl">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        {{ __('doctors.edit') }}
                    </a>
                @endcan
            </div>
        </div>
    </div>

    <!-- Card Body -->
    <div class="p-6 bg-gradient-to-br from-gray-50 to-white">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Professional Information -->
            <div class="bg-white rounded-xl p-5 shadow-md border border-gray-100">
                <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <div class="p-2 bg-indigo-100 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    {{ __('doctors.professional_information') }}
                </h4>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2.5 border-b border-gray-100 hover:bg-gray-50 rounded-lg px-2 transition-colors">
                        <span class="text-sm font-medium text-gray-600">{{ __('doctors.specialization') }}:</span>
                        <div class="text-right">
                            <div class="text-sm font-semibold text-gray-900">{{ __('doctors.primary') }}: {{ ucfirst(str_replace('_', ' ', $doctor->primary_specialization ?? 'Not set')) }}</div>
                            @if($doctor->specialization_level)
                                <div class="text-xs text-gray-500 mt-1">{{ __('doctors.level') }}: <span class="font-semibold text-indigo-600">{{ ucfirst($doctor->specialization_level) }}</span></div>
                            @endif
                        </div>
                    </div>
                    <div class="flex justify-between items-center py-2.5 border-b border-gray-100 hover:bg-gray-50 rounded-lg px-2 transition-colors">
                        <span class="text-sm font-medium text-gray-600">{{ __('doctors.working_hours') }}:</span>
                        <div class="text-right">
                            <div class="text-sm font-semibold text-gray-900">{{ __('doctors.start') }}: {{ $doctor->start_time ? \Carbon\Carbon::parse($doctor->start_time)->format('H:i') : __('Not set') }}</div>
                            <div class="text-sm font-semibold text-gray-900">{{ __('doctors.end') }}: {{ $doctor->end_time ? \Carbon\Carbon::parse($doctor->end_time)->format('H:i') : __('Not set') }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ __('doctors.emergency') }}:
                                @if($doctor->emergency_availability)
                                    <span class="font-semibold text-green-600">{{ __('doctors.yes') }}</span>
                                @else
                                    <span class="font-semibold text-gray-500">{{ __('doctors.no') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Salary Information -->
            <div class="bg-white rounded-xl p-5 shadow-md border border-gray-100">
                <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <div class="p-2 bg-green-100 rounded-lg mr-3">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                    {{ __('doctors.salary_information') }}
                </h4>
                @if($doctor->salary)
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2.5 border-b border-gray-100 hover:bg-gray-50 rounded-lg px-2 transition-colors">
                            <span class="text-sm font-medium text-gray-600">{{ __('doctors.salary_type') }}:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $doctor->salary->salary_type)) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2.5 border-b border-gray-100 hover:bg-gray-50 rounded-lg px-2 transition-colors">
                            <span class="text-sm font-medium text-gray-600">{{ __('doctors.working_days_week') }}:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $doctor->salary->working_days_per_week }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2.5 border-b border-gray-100 hover:bg-gray-50 rounded-lg px-2 transition-colors">
                            <span class="text-sm font-medium text-gray-600">{{ __('doctors.daily_hours') }}:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ number_format($doctor->salary->daily_working_hours, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2.5 border-b border-gray-100 hover:bg-gray-50 rounded-lg px-2 transition-colors">
                            <span class="text-sm font-medium text-gray-600">{{ __('doctors.overtime_rate') }}:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $doctor->salary->overtime_rate }}x</span>
                        </div>
                        <div class="flex justify-between items-center py-2.5 hover:bg-gray-50 rounded-lg px-2 transition-colors">
                            <span class="text-sm font-medium text-gray-600">{{ __('doctors.contract') }}:</span>
                            <div class="text-right">
                                <div class="text-sm font-semibold text-gray-900">{{ __('doctors.start') }}: {{ $doctor->salary->contract_start_date ? $doctor->salary->contract_start_date->format('M j, Y') : __('Not set') }}</div>
                                <div class="text-sm font-semibold text-gray-900">{{ __('doctors.end') }}: {{ $doctor->salary->contract_end_date ? $doctor->salary->contract_end_date->format('M j, Y') : __('Not set') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('salaries.edit', $doctor->salary) }}"
                           class="text-indigo-600 hover:text-indigo-700 text-sm font-semibold flex items-center transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            {{ __('doctors.edit_salary') }}
                        </a>
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-gray-500 mb-3">{{ __('doctors.no_salary_configured') }}</p>
                        @can('create', \App\Models\DoctorSalary::class)
                            <a href="{{ route('salaries.create') }}?doctor_id={{ $doctor->id }}"
                               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-semibold rounded-lg text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition-colors">
                                {{ __('doctors.set_up_salary') }}
                            </a>
                        @endcan
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl p-5 shadow-md border border-gray-100">
            <h4 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg mr-3">
                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                {{ __('doctors.recent_activity') }}
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h5 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ __('doctors.recent_appointments') }}
                    </h5>
                    @if($doctor->appointments && $doctor->appointments->count() > 0)
                        @foreach($doctor->appointments->take(2) as $appointment)
                            @if($appointment && $appointment->appointment_date)
                                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-gray-50 to-white rounded-lg mb-2 border border-gray-100 hover:shadow-md transition-all">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $appointment->patient && $appointment->patient->name ? $appointment->patient->name : 'N/A' }}</p>
                                        <p class="text-xs text-gray-600 mt-1">{{ $appointment->appointment_date->format('M j, Y') }} at {{ $appointment->appointment_time ?? 'N/A' }}</p>
                                    </div>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        @if($appointment->status == 'confirmed') bg-green-100 text-green-800 border border-green-200
                                        @elseif($appointment->status == 'pending') bg-yellow-100 text-yellow-800 border border-yellow-200
                                        @elseif($appointment->status == 'completed') bg-blue-100 text-blue-800 border border-blue-200
                                        @else bg-gray-100 text-gray-800 border border-gray-200 @endif">
                                        {{ is_string($appointment->status) ? ucfirst($appointment->status) : 'N/A' }}
                                    </span>
                                </div>
                            @endif
                        @endforeach
                    @else
                        <p class="text-sm text-gray-500 italic">No recent appointments.</p>
                    @endif
                </div>
                <div>
                    <h5 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        {{ __('doctors.recent_treatments') }}
                    </h5>
                    @if($doctor->treatments && $doctor->treatments->count() > 0)
                        @foreach($doctor->treatments->take(2) as $treatment)
                            @if($treatment && $treatment->treatment_date)
                                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-gray-50 to-white rounded-lg mb-2 border border-gray-100 hover:shadow-md transition-all">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $treatment->patient && $treatment->patient->name ? $treatment->patient->name : 'N/A' }}</p>
                                        <p class="text-xs text-gray-600 mt-1">{{ ($treatment->treatmentType && $treatment->treatmentType->name) ? $treatment->treatmentType->name : 'Treatment' }} - {{ $treatment->treatment_date->format('M j, Y') }}</p>
                                    </div>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        @if($treatment->status == 'completed') bg-green-100 text-green-800 border border-green-200
                                        @elseif($treatment->status == 'in_progress') bg-blue-100 text-blue-800 border border-blue-200
                                        @else bg-gray-100 text-gray-800 border border-gray-200 @endif">
                                        {{ is_string($treatment->status) ? ucfirst(str_replace('_', ' ', $treatment->status)) : 'N/A' }}
                                    </span>
                                </div>
                            @endif
                        @endforeach
                    @else
                        <p class="text-sm text-gray-500 italic">No recent treatments.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
