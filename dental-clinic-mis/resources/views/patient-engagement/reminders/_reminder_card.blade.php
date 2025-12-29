@props(['reminder'])

<div class="bg-white p-6 rounded-lg shadow-md border border-gray-200 hover:shadow-lg transition-shadow">
    <div class="flex items-start justify-between">
        <div class="flex items-center">
            @if($reminder->appointment->patient->profile_photo)
                <img src="{{ asset('storage/' . $reminder->appointment->patient->profile_photo) }}" class="h-12 w-12 rounded-full mr-4">
            @else
                <div class="h-12 w-12 rounded-full bg-gray-300 mr-4 flex items-center justify-center">
                    <span class="text-gray-600 font-bold">{{ substr($reminder->appointment->patient->name, 0, 1) }}</span>
                </div>
            @endif
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $reminder->appointment->patient->name }}</h3>
                <p class="text-sm text-gray-600">{{ $reminder->appointment->patient->phone }}</p>
                <p class="text-sm text-gray-500">ملاقات: {{ $reminder->appointment->appointment_date->format('Y-m-d H:i') }}</p>
            </div>
        </div>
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
    </div>

    <div class="mt-4">
        <p class="text-sm text-gray-700">
            <strong>یادونه نېټه:</strong> {{ $reminder->reminder_date->format('Y-m-d H:i') }}
        </p>
        <p class="text-sm text-gray-700">
            <strong>ډول:</strong>
            @if($reminder->reminder_type == 'sms') SMS
            @elseif($reminder->reminder_type == 'email') ایمیل
            @else فون
            @endif
        </p>
    </div>

    <div class="mt-4">
        <p class="text-sm text-gray-600">{{ Str::limit($reminder->message, 100) }}</p>
    </div>

    <div class="mt-4 flex gap-2">
        <a href="{{ route('patient-engagement.reminders.show', $reminder) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">ښودل</a>
        <a href="{{ route('patient-engagement.reminders.edit', $reminder) }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">تازه کول</a>
    </div>
</div>