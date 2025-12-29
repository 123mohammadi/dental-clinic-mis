@extends('layouts.app')

@section('title', 'د یادونې تازه کول')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">د یادونې تازه کول</h1>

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

    <form method="POST" action="{{ route('patient-engagement.reminders.update', $reminder) }}" class="bg-white shadow rounded-lg p-8">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ملاقات انتخاب کړئ <span class="text-red-500">*</span></label>
                <select name="appointment_id" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    @foreach($appointments as $appointment)
                        <option value="{{ $appointment->id }}" {{ old('appointment_id', $reminder->appointment_id) == $appointment->id ? 'selected' : '' }}>
                            {{ $appointment->patient->name }} - {{ $appointment->appointment_date->format('Y-m-d') }} {{ $appointment->start_time->format('H:i') }} ({{ $appointment->doctor->name }})
                        </option>
                    @endforeach
                </select>
                @error('appointment_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د یادونې نېټه او وخت <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $reminder->scheduled_at->format('Y-m-d\TH:i')) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                @error('scheduled_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">د یادونې ډول <span class="text-red-500">*</span></label>
                <select name="reminder_type" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="email" {{ old('reminder_type', $reminder->reminder_type) == 'email' ? 'selected' : '' }}>ایمیل</option>
                    <option value="sms" {{ old('reminder_type', $reminder->reminder_type) == 'sms' ? 'selected' : '' }}>SMS</option>
                    <option value="push" {{ old('reminder_type', $reminder->reminder_type) == 'push' ? 'selected' : '' }}>پوش نوټيفيکیشن</option>
                </select>
                @error('reminder_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Current Status Display -->
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-sm font-medium text-gray-700 mb-2">اوسنی حالت</h3>
            <p class="text-sm">
                <span class="font-medium">حالت:</span>
                <span class="px-2 py-1 text-xs rounded-full
                    @if($reminder->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($reminder->status == 'sent') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800
                    @endif">
                    @if($reminder->status == 'pending') انتظار
                    @elseif($reminder->status == 'sent') ارسالیز
                    @else لغوه
                    @endif
                </span>
                @if($reminder->sent_at)
                    <span class="ml-4 text-gray-600">ارسالیز شوی: {{ $reminder->sent_at->format('Y-m-d H:i') }}</span>
                @endif
            </p>
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700">تازه کړئ</button>
            <a href="{{ route('patient-engagement.reminders.show', $reminder) }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700">ښودل</a>
            <a href="{{ route('patient-engagement.reminders') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600">بیرته</a>
        </div>
    </form>
</div>
@endsection