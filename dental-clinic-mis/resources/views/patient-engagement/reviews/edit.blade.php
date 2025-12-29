@extends('layouts.app')

@section('title', __('patient-engagement.patient_reviews') . ' - ' . __('common.edit'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">{{ __('patient-engagement.patient_reviews') }}</h1>
            <p class="mt-1 text-sm text-gray-600">{{ __('common.edit_record') }}</p>
        </div>

        <form action="{{ route('patient-engagement.reviews.update', $review) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Patient Selection -->
                <div>
                    <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('patients.patient') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="patient_id" id="patient_id" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">{{ __('common.select_patient') }}</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ $review->patient_id == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }} ({{ $patient->patient_id }})
                            </option>
                        @endforeach
                    </select>
                    @error('patient_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rating -->
                <div>
                    <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('patient-engagement.rating') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="rating" id="rating" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">{{ __('common.select_rating') }}</option>
                        <option value="5" {{ $review->rating == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5) - {{ __('patient-engagement.excellent') }}</option>
                        <option value="4" {{ $review->rating == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4) - {{ __('patient-engagement.very_good') }}</option>
                        <option value="3" {{ $review->rating == 3 ? 'selected' : '' }}>⭐⭐⭐ (3) - {{ __('patient-engagement.good') }}</option>
                        <option value="2" {{ $review->rating == 2 ? 'selected' : '' }}>⭐⭐ (2) - {{ __('patient-engagement.fair') }}</option>
                        <option value="1" {{ $review->rating == 1 ? 'selected' : '' }}>⭐ (1) - {{ __('patient-engagement.poor') }}</option>
                    </select>
                    @error('rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Language -->
                <div>
                    <label for="language" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('common.language') }} <span class="text-red-500">*</span>
                    </label>
                    <select name="language" id="language" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">{{ __('common.select_language') }}</option>
                        <option value="en" {{ $review->language == 'en' ? 'selected' : '' }}>English</option>
                        <option value="ps" {{ $review->language == 'ps' ? 'selected' : '' }}>پښتو</option>
                    </select>
                    @error('language')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Comment -->
            <div class="mt-6">
                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('patient-engagement.comment') }} <span class="text-red-500">*</span>
                </label>
                <textarea name="comment" id="comment" rows="4" required
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                          placeholder="{{ __('patient-engagement.write_your_review') }}">{{ old('comment', $review->comment) }}</textarea>
                @error('comment')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Anonymous Option -->
            <div class="mt-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_anonymous" value="1" {{ $review->is_anonymous ? 'checked' : '' }}
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <span class="ml-2 text-sm text-gray-700">{{ __('patient-engagement.post_anonymously') }}</span>
                </label>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('patient-engagement.reviews') }}"
                   class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    {{ __('common.cancel') }}
                </a>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                    {{ __('common.update') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection