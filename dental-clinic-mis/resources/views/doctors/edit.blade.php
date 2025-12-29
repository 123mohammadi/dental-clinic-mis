@extends('layouts.app')

@section('title', __('Edit Doctor'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('Edit Doctor') }}</h1>
                    <p class="mt-2 text-gray-600">{{ __('Update doctor profile information') }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('doctors.show', $doctor) }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        View Profile
                    </a>
                    <a href="{{ route('doctors.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form method="POST" action="{{ route('doctors.update', $doctor) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="md:col-span-2">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ __('Basic Information') }}</h2>
                    </div>

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Full Name') }}</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $doctor->user->name) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $doctor->user->email) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('Phone') }}</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $doctor->user->phone) }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- WhatsApp Number -->
                    <div>
                        <label for="whatsapp_number" class="block text-sm font-medium text-gray-700">{{ __('doctors.whatsapp_number') }}</label>
                        <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', $doctor->whatsapp_number) }}"
                               placeholder="+93701234567"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('whatsapp_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Password (Optional) -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">{{ __('Password') }} <span class="text-gray-500">(leave empty to keep current)</span></label>
                        <input type="password" name="password" id="password"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Profile Photo -->
                    <div>
                        <label for="profile_photo" class="block text-sm font-medium text-gray-700">{{ __('Profile Photo') }}</label>
                        @if($doctor->user->profile_photo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$doctor->user->profile_photo) }}"
                                     alt="{{ $doctor->user->name }}"
                                     class="h-20 w-20 rounded-full object-cover">
                            </div>
                        @endif
                        <input type="file" name="profile_photo" id="profile_photo" accept="image/*"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('profile_photo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Gender -->
                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700">{{ __('Gender') }}</label>
                        <select name="gender" id="gender"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                            <option value="">{{ __('Select Gender') }}</option>
                            <option value="male" {{ old('gender', $doctor->gender) == 'male' ? 'selected' : '' }}>{{ __('Male') }}</option>
                            <option value="female" {{ old('gender', $doctor->gender) == 'female' ? 'selected' : '' }}>{{ __('Female') }}</option>
                            <option value="other" {{ old('gender', $doctor->gender) == 'other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                        </select>
                        @error('gender') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-gray-700">{{ __('Date of Birth') }}</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $doctor->date_of_birth ? $doctor->date_of_birth->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('date_of_birth') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-gray-700">{{ __('Address') }}</label>
                        <textarea name="address" id="address" rows="3"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">{{ old('address', $doctor->address) }}</textarea>
                        @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Hire Date -->
                    <div>
                        <label for="hire_date" class="block text-sm font-medium text-gray-700">{{ __('Hire Date') }}</label>
                        <input type="date" name="hire_date" id="hire_date" value="{{ old('hire_date', $doctor->hire_date ? $doctor->hire_date->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                        @error('hire_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Primary Specialization -->
                    <div>
                        <label for="primary_specialization" class="block text-sm font-medium text-gray-700">{{ __('Primary Specialization') }}</label>
                        <select name="primary_specialization" id="primary_specialization"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                            <option value="">{{ __('Select Specialization') }}</option>
                            <option value="general_dentist" {{ old('primary_specialization', $doctor->primary_specialization) == 'general_dentist' ? 'selected' : '' }}>General Dentist</option>
                            <option value="orthodontist" {{ old('primary_specialization', $doctor->primary_specialization) == 'orthodontist' ? 'selected' : '' }}>Orthodontist</option>
                            <option value="oral_surgeon" {{ old('primary_specialization', $doctor->primary_specialization) == 'oral_surgeon' ? 'selected' : '' }}>Oral Surgeon</option>
                            <option value="pediatric_dentist" {{ old('primary_specialization', $doctor->primary_specialization) == 'pediatric_dentist' ? 'selected' : '' }}>Pediatric Dentist</option>
                        </select>
                        @error('primary_specialization') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Specialization Level -->
                    <div>
                        <label for="specialization_level" class="block text-sm font-medium text-gray-700">{{ __('Specialization Level') }}</label>
                        <select name="specialization_level" id="specialization_level"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-clinic-500 focus:border-clinic-500">
                            <option value="junior" {{ old('specialization_level', $doctor->specialization_level ?? 'junior') == 'junior' ? 'selected' : '' }}>Junior</option>
                            <option value="senior" {{ old('specialization_level', $doctor->specialization_level) == 'senior' ? 'selected' : '' }}>Senior</option>
                            <option value="consultant" {{ old('specialization_level', $doctor->specialization_level) == 'consultant' ? 'selected' : '' }}>Consultant</option>
                        </select>
                        @error('specialization_level') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="bg-clinic-600 hover:bg-clinic-700 text-white px-6 py-3 rounded-lg transition-colors duration-200">
                        {{ __('Update Doctor') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection