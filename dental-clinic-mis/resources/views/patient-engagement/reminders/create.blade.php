@extends('layouts.app')

@section('title', 'نوی یادونه اضافه کړئ')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">نوی یادونه اضافه کړئ</h1>

    <!-- Success/Error Notifications -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('patient-engagement.reminders.store') }}" class="bg-white shadow rounded-lg p-8">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ملاقات انتخاب کړئ <span class="text-red-500">*</span></label>
                <select name="appointment_id" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    @foreach($appointments as $appointment)
                        <option value="{{ $appointment->id }}" {{ old('appointment_id') == $appointment->id ? 'selected' : '' }}>
                            {{ $appointment->patient->name }} - {{ $appointment->appointment_date->format('Y-m-d') }} {{ $appointment->start_time->format('H:i') }} ({{ $appointment->doctor->name }})
                        </option>
                    @endforeach
                </select>
                @error('appointment_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د یادونې نېټه او وخت <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                @error('scheduled_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">د یادونې ډول <span class="text-red-500">*</span></label>
                <select name="reminder_type" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="email" {{ old('reminder_type') == 'email' ? 'selected' : '' }}>ایمیل</option>
                    <option value="sms" {{ old('reminder_type') == 'sms' ? 'selected' : '' }}>SMS</option>
                    <option value="push" {{ old('reminder_type') == 'push' ? 'selected' : '' }}>پوش نوټيفيکیشن</option>
                </select>
                @error('reminder_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700">ذخیره کړئ</button>
            <a href="{{ route('patient-engagement.reminders') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600">بیرته</a>
        </div>
    </form>
</div>
@endsection