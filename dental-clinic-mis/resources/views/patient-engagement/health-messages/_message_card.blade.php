@props(['message'])

<div class="bg-white p-6 rounded-lg shadow-md border border-gray-200 hover:shadow-lg transition-shadow">
    <div class="flex items-start justify-between mb-4">
        <div class="flex items-center">
            @if($message->patient->profile_photo)
                <img src="{{ asset('storage/' . $message->patient->profile_photo) }}" class="h-12 w-12 rounded-full mr-4">
            @else
                <div class="h-12 w-12 rounded-full bg-gray-300 mr-4 flex items-center justify-center">
                    <span class="text-gray-600 font-bold">{{ substr($message->patient->name, 0, 1) }}</span>
                </div>
            @endif
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $message->patient->name }}</h3>
                <p class="text-sm text-gray-600">{{ $message->patient->phone }}</p>
                <p class="text-sm text-gray-500">
                    @if($message->sent_at)
                        ارسالیز: {{ $message->sent_at->format('Y-m-d H:i') }}
                    @else
                        نه دی ارسالیز
                    @endif
                </p>
            </div>
        </div>
        <span class="px-2 py-1 text-xs rounded-full
            @if($message->status == 'sent') bg-green-100 text-green-800
            @elseif($message->status == 'scheduled') bg-blue-100 text-blue-800
            @else bg-yellow-100 text-yellow-800
            @endif">
            @if($message->status == 'sent') ارسالیز
            @elseif($message->status == 'scheduled') مهالویش
            @else مسوده
            @endif
        </span>
    </div>

    <div class="mb-4">
        <h4 class="font-semibold text-gray-900 mb-2">{{ $message->subject }}</h4>
        <p class="text-sm text-gray-700">{{ Str::limit($message->message, 100) }}</p>
    </div>

    <div class="flex items-center justify-between">
        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
            @if($message->message_type == 'reminder') یادونه
            @elseif($message->message_type == 'follow_up') تعقیب
            @elseif($message->message_type == 'health_tip') روغتیا ګټورې خبرې
            @else تبلیغات
            @endif
        </span>

        <div class="flex gap-2">
            <a href="{{ route('patient-engagement.health-messages.show', $message) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">ښودل</a>
            <a href="{{ route('patient-engagement.health-messages.edit', $message) }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">تازه کول</a>
        </div>
    </div>
</div>