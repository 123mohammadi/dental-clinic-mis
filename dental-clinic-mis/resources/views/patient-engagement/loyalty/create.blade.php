@extends('layouts.app')

@section('title', 'د مریضانو وفاداري پروګرام - نوی مریض اضافه کړئ')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">د مریضانو وفاداري پروګرام - نوی مریض اضافه کړئ</h1>
        </div>

        <form method="POST" action="{{ route('patient-engagement.loyalty.store') }}" class="p-6">
            @csrf

            <!-- Patient Selection -->
            <div class="mb-6">
                <label for="patient_id" class="block text-sm font-medium text-gray-700 mb-2">مریض انتخاب کړئ</label>
                <select name="patient_id" id="patient_id" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">مریض انتخاب کړئ...</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->patient_id }})</option>
                    @endforeach
                </select>
                @error('patient_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Initial Points -->
            <div class="mb-6">
                <label for="points" class="block text-sm font-medium text-gray-700 mb-2">لومړني نمرې (اختیاري)</label>
                <input type="number" name="points" id="points" value="{{ old('points', 0) }}" min="0"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @error('points')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Expiry Date -->
            <div class="mb-6">
                <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">د پای نیټه (اختیاري)</label>
                <input type="date" name="expiry_date" id="expiry_date" value="{{ old('expiry_date') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @error('expiry_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3">
                <a href="{{ route('patient-engagement.loyalty-dashboard') }}"
                   class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    لغوه
                </a>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                    اضافه کړئ
                </button>
            </div>
        </form>
    </div>
</div>
@endsection