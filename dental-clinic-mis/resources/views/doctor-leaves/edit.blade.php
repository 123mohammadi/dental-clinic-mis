@extends('layouts.app')

@section('title', __('Edit Doctor Leave'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('Edit Doctor Leave') }}</h1>
                    <p class="mt-2 text-gray-600">{{ __('Update leave information') }}</p>
                </div>
                <a href="{{ route('doctor-leaves.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    {{ __('Cancel') }}
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form method="POST" action="{{ route('doctor-leaves.update', $doctorLeave) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Doctor Selection -->
                    <div>
                        <label for="doctor_id" class="block text-sm font-medium text-gray-700">{{ __('Doctor') }}</label>
                        <select name="doctor_id" id="doctor_id"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                            <option value="">{{ __('Select Doctor') }}</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}" {{ (old('doctor_id') ?? $doctorLeave->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->user->name }} ({{ $doctor->doctor_id }})
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Leave Type -->
                    <div>
                        <label for="leave_type" class="block text-sm font-medium text-gray-700">{{ __('Leave Type') }}</label>
                        <select name="leave_type" id="leave_type"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                            <option value="">{{ __('Select Type') }}</option>
                            <option value="sick" {{ (old('leave_type') ?? $doctorLeave->leave_type) == 'sick' ? 'selected' : '' }}>Sick Leave</option>
                            <option value="vacation" {{ (old('leave_type') ?? $doctorLeave->leave_type) == 'vacation' ? 'selected' : '' }}>Vacation</option>
                            <option value="personal" {{ (old('leave_type') ?? $doctorLeave->leave_type) == 'personal' ? 'selected' : '' }}>Personal</option>
                            <option value="maternity" {{ (old('leave_type') ?? $doctorLeave->leave_type) == 'maternity' ? 'selected' : '' }}>Maternity</option>
                            <option value="other" {{ (old('leave_type') ?? $doctorLeave->leave_type) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('leave_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Start Date -->
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700">{{ __('Start Date') }}</label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $doctorLeave->start_date->format('Y-m-d')) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('start_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- End Date -->
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700">{{ __('End Date') }}</label>
                        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $doctorLeave->end_date->format('Y-m-d')) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('end_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Reason -->
                    <div class="md:col-span-2">
                        <label for="reason" class="block text-sm font-medium text-gray-700">{{ __('Reason') }}</label>
                        <textarea name="reason" id="reason" rows="4"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500"
                                  placeholder="{{ __('Optional reason for the leave...') }}">{{ old('reason', $doctorLeave->reason) }}</textarea>
                        @error('reason') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="bg-clinic-600 hover:bg-clinic-700 text-white px-6 py-3 rounded-lg transition-colors duration-200">
                        {{ __('Update Leave Record') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection