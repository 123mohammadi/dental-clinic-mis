@extends('layouts.app')

@section('title', 'د یادونې ښودل')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">د یادونې ښودل</h1>
        <div class="flex gap-2">
            <a href="{{ route('patient-engagement.reminders.edit', $reminder) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                تازه کول
            </a>
            <a href="{{ route('patient-engagement.reminders') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                بیرته
            </a>
        </div>
    </div>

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

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <h2 class="text-xl font-semibold text-gray-900">د یادونې تفصیلات</h2>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Patient Information -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">د مریض معلومات</h3>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            @if($reminder->appointment->patient->profile_photo)
                                <img src="{{ asset('storage/' . $reminder->appointment->patient->profile_photo) }}" class="h-12 w-12 rounded-full mr-3">
                            @endif
                            <div>
                                <p class="font-medium">{{ $reminder->appointment->patient->name }}</p>
                                <p class="text-sm text-gray-600">{{ $reminder->appointment->patient->phone }}</p>
                                <p class="text-sm text-gray-600">{{ $reminder->appointment->patient->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appointment Information -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">د ملاقات معلومات</h3>
                    <div class="space-y-2">
                        <p><span class="font-medium">نېټه:</span> {{ $reminder->appointment->appointment_date->format('Y-m-d') }}</p>
                        <p><span class="font-medium">وخت:</span> {{ $reminder->appointment->start_time->format('H:i') }} - {{ $reminder->appointment->end_time->format('H:i') }}</p>
                        <p><span class="font-medium">ډاکتر:</span> {{ $reminder->appointment->doctor->name }}</p>
                        <p><span class="font-medium">حالت:</span>
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($reminder->appointment->status == 'scheduled') bg-blue-100 text-blue-800
                                @elseif($reminder->appointment->status == 'completed') bg-green-100 text-green-800
                                @elseif($reminder->appointment->status == 'cancelled') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                @if($reminder->appointment->status == 'scheduled') برنامه شوی
                                @elseif($reminder->appointment->status == 'completed') بشپړ شوی
                                @elseif($reminder->appointment->status == 'cancelled') لغوه شوی
                                @else {{ $reminder->appointment->status }}
                                @endif
                            </span>
                        </p>
                    </div>
                </div>

                <!-- Reminder Details -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">د یادونې تفصیلات</h3>
                    <div class="space-y-2">
                        <p><span class="font-medium">د یادونې ډول:</span>
                            @if($reminder->reminder_type == 'sms') SMS
                            @elseif($reminder->reminder_type == 'email') ایمیل
                            @else پوش نوټيفيکیشن
                            @endif
                        </p>
                        <p><span class="font-medium">د یادونې نېټه:</span> {{ $reminder->scheduled_at->format('Y-m-d H:i') }}</p>
                        <p><span class="font-medium">حالت:</span>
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
                        </p>
                        @if($reminder->sent_at)
                            <p><span class="font-medium">ارسالیز شوی:</span> {{ $reminder->sent_at->format('Y-m-d H:i') }}</p>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">عملونه</h3>
                    <div class="space-y-2">
                        @if($reminder->status == 'pending')
                            <form action="{{ route('patient-engagement.reminders.send', $reminder) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                                    یادونه واستوئ
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('patient-engagement.reminders.edit', $reminder) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 text-sm inline-block">
                            تازه کول
                        </a>
                        <form action="{{ route('patient-engagement.reminders.destroy', $reminder) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-sm" onclick="return confirm('ډاډه یاست چې حذف کړئ؟')">
                                حذف
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection