@extends('layouts.app')

@section('title', 'د روغتیا پیغام ښودل')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">د روغتیا پیغام ښودل</h1>
        <div class="flex gap-2">
            <a href="{{ route('patient-engagement.health-messages.edit', $message) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                تازه کول
            </a>
            <a href="{{ route('patient-engagement.health-messages') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                بیرته
            </a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Patient Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">د مریض معلومات</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">نوم</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $message->patient->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">تلفن</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $message->patient->phone }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">ایمیل</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $message->patient->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Message Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">د پیغام معلومات</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">موضوع</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $message->subject }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">د پیغام ډول</label>
                        <p class="mt-1 text-sm text-gray-900">
                            @if($message->message_type == 'reminder') یادونه
                            @elseif($message->message_type == 'follow_up') تعقیب
                            @elseif($message->message_type == 'health_tip') روغتیا ګټورې خبرې
                            @else تبلیغات
                            @endif
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">حالت</label>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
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
                </div>
            </div>
        </div>

        <hr class="my-6">

        <!-- Message Content -->
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-4">د پیغام متن</h3>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $message->message }}</p>
            </div>
        </div>

        <!-- Timestamps -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">د جوړېدو نېټه</label>
                <p class="mt-1 text-sm text-gray-900">{{ $message->created_at->format('Y-m-d H:i') }}</p>
            </div>
            @if($message->sent_at)
            <div>
                <label class="block text-sm font-medium text-gray-700">د ارسالیز نېټه</label>
                <p class="mt-1 text-sm text-gray-900">{{ $message->sent_at->format('Y-m-d H:i') }}</p>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="mt-8 flex gap-4">
            <a href="{{ route('patient-engagement.health-messages.edit', $message) }}" class="bg-yellow-600 text-white px-6 py-3 rounded-lg hover:bg-yellow-700">
                تازه کول
            </a>
            <form action="{{ route('patient-engagement.health-messages.destroy', $message) }}" method="POST" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700" onclick="return confirm('ډاډه یاست چې حذف کړئ؟')">
                    حذف
                </button>
            </form>
            <a href="{{ route('patient-engagement.health-messages') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600">
                بیرته
            </a>
        </div>
    </div>
</div>
@endsection