@extends('layouts.app')

@section('title', __('Doctor Leave Details'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('Doctor Leave Details') }}</h1>
                    <p class="mt-2 text-gray-600">{{ __('View detailed information about this leave record') }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('doctor-leaves.edit', $doctorLeave) }}"
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        {{ __('Edit') }}
                    </a>
                    <a href="{{ route('doctor-leaves.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        {{ __('Back to List') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Main Information Card -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Leave Overview Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-clinic-50 to-blue-50">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-clinic-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-clinic-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m0 0l-2-2m2 2l2-2m2-6H6"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h2 class="text-xl font-semibold text-gray-900">{{ __('Leave Overview') }}</h2>
                                <p class="text-sm text-gray-600">{{ __('Basic leave information and status') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Leave Type -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500">{{ __('Leave Type') }}</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ ucfirst($doctorLeave->leave_type) }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Duration -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500">{{ __('Duration') }}</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $doctorLeave->start_date->diffInDays($doctorLeave->end_date) + 1 }} {{ __('days') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Start Date -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 4v10m0 0l-2-2m2 2l2-2m2-6H6"/>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500">{{ __('Start Date') }}</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $doctorLeave->start_date->format('M j, Y') }}</p>
                                        <p class="text-sm text-gray-600">{{ $doctorLeave->start_date->format('l') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- End Date -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500">{{ __('End Date') }}</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $doctorLeave->end_date->format('M j, Y') }}</p>
                                        <p class="text-sm text-gray-600">{{ $doctorLeave->end_date->format('l') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reason -->
                        @if($doctorLeave->reason)
                            <div class="mt-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-3">{{ __('Reason for Leave') }}</h3>
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-blue-800">{{ $doctorLeave->reason }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Timeline Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">{{ __('Leave Timeline') }}</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-3 h-3 bg-green-500 rounded-full"></div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">{{ __('Leave Starts') }}</p>
                                    <p class="text-sm text-gray-600">{{ $doctorLeave->start_date->format('l, F j, Y') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-3 h-3 bg-red-500 rounded-full"></div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">{{ __('Leave Ends') }}</p>
                                    <p class="text-sm text-gray-600">{{ $doctorLeave->end_date->format('l, F j, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">

                <!-- Doctor Information Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-emerald-50">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h2 class="text-xl font-semibold text-gray-900">{{ __('Doctor Information') }}</h2>
                                <p class="text-sm text-gray-600">{{ __('Leave applicant details') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center mb-4">
                            @if($doctorLeave->doctor->user->profile_photo)
                                <img src="{{ asset('storage/'.$doctorLeave->doctor->user->profile_photo) }}"
                                     alt="{{ $doctorLeave->doctor->user->name }}"
                                     class="h-16 w-16 rounded-full object-cover border-4 border-gray-100">
                            @else
                                <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center border-4 border-gray-100">
                                    <svg class="h-8 w-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $doctorLeave->doctor->user->name }}</h3>
                                <p class="text-sm text-gray-600">{{ $doctorLeave->doctor->doctor_id }}</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('Specialization') }}</p>
                                <p class="text-sm text-gray-900">{{ $doctorLeave->doctor->primary_specialization ?? 'Not specified' }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('Level') }}</p>
                                <p class="text-sm text-gray-900">{{ ucfirst($doctorLeave->doctor->specialization_level ?? 'junior') }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('Email') }}</p>
                                <p class="text-sm text-gray-900">{{ $doctorLeave->doctor->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ __('Phone') }}</p>
                                <p class="text-sm text-gray-900">{{ $doctorLeave->doctor->user->phone ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status & Actions Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">{{ __('Status & Actions') }}</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <!-- Status Badge -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-2">{{ __('Status') }}</p>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                @if($doctorLeave->leave_type == 'sick') bg-red-100 text-red-800
                                @elseif($doctorLeave->leave_type == 'vacation') bg-blue-100 text-blue-800
                                @elseif($doctorLeave->leave_type == 'personal') bg-yellow-100 text-yellow-800
                                @elseif($doctorLeave->leave_type == 'maternity') bg-pink-100 text-pink-800
                                @else bg-gray-100 text-gray-800 @endif">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                {{ __('Active') }}
                            </span>
                        </div>

                        <!-- Quick Actions -->
                        <div>
                            <p class="text-sm font-medium text-gray-500 mb-3">{{ __('Quick Actions') }}</p>
                            <div class="space-y-2">
                                <a href="{{ route('doctor-leaves.edit', $doctorLeave) }}"
                                   class="w-full bg-yellow-50 hover:bg-yellow-100 text-yellow-800 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    {{ __('Edit Leave') }}
                                </a>
                                <a href="{{ route('doctor-leaves.index') }}"
                                   class="w-full bg-gray-50 hover:bg-gray-100 text-gray-800 px-3 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                    </svg>
                                    {{ __('View All Leaves') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metadata Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-900">{{ __('Record Information') }}</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">{{ __('Created') }}</span>
                                <span class="text-gray-900">{{ $doctorLeave->created_at->format('M j, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">{{ __('Last Updated') }}</span>
                                <span class="text-gray-900">{{ $doctorLeave->updated_at->format('M j, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">{{ __('Record ID') }}</span>
                                <span class="text-gray-900 font-mono">#{{ $doctorLeave->id }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Danger Zone -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-red-200">
                    <div class="px-6 py-4 border-b border-red-200 bg-red-50">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h2 class="text-lg font-semibold text-red-900">{{ __('Danger Zone') }}</h2>
                                <p class="text-sm text-red-700">{{ __('Irreversible actions') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-600 mb-4">
                            {{ __('Deleting this leave record will permanently remove it from the system. This action cannot be undone.') }}
                        </p>
                        <form method="POST" action="{{ route('doctor-leaves.destroy', $doctorLeave) }}"
                              onsubmit="return confirm('Are you absolutely sure you want to delete this leave record? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                {{ __('Delete Leave Record') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection