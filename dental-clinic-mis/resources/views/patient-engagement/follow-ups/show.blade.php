@extends('layouts.app')

@section('title', 'د تعقیب ښودل')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">د تعقیب ښودل</h1>
        <div class="flex gap-2">
            <a href="{{ route('patient-engagement.follow-ups.edit', $followUp) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                تازه کول
            </a>
            <a href="{{ route('patient-engagement.follow-ups') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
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
                        <p class="mt-1 text-sm text-gray-900">{{ $followUp->treatment->patient->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">تلفن</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $followUp->treatment->patient->phone }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">ایمیل</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $followUp->treatment->patient->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Treatment Information -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4">د علاج معلومات</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">د علاج ډول</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $followUp->treatment->treatmentType->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">د علاج نېټه</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $followUp->treatment->treatment_date->format('Y-m-d') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">ډاکټر</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $followUp->treatment->doctor->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-6">

        <!-- Follow-up Details -->
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-4">د تعقیب تفصیلات</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">د تعقیب ډول</label>
                    <p class="mt-1 text-sm text-gray-900">
                        @if($followUp->follow_up_type == 'checkup')
                            معاینه
                        @elseif($followUp->follow_up_type == 'medication')
                            دوا
                        @elseif($followUp->follow_up_type == 'hygiene')
                            پاکوالی
                        @else
                            نور
                        @endif
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">د تعقیب نېټه</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $followUp->scheduled_at->format('Y-m-d H:i') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">حالت</label>
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                        @if($followUp->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($followUp->status == 'completed') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800
                        @endif">
                        @if($followUp->status == 'pending') انتظار
                        @elseif($followUp->status == 'completed') بشپړ
                        @else لغوه
                        @endif
                    </span>
                </div>
                @if($followUp->completed_at)
                <div>
                    <label class="block text-sm font-medium text-gray-700">د بشپړېدو نېټه</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $followUp->completed_at->format('Y-m-d H:i') }}</p>
                </div>
                @endif
            </div>

            @if($followUp->notes)
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700">یادښتونه</label>
                <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded">{{ $followUp->notes }}</p>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="mt-8 flex gap-4">
            <a href="{{ route('patient-engagement.follow-ups.edit', $followUp) }}" class="bg-yellow-600 text-white px-6 py-3 rounded-lg hover:bg-yellow-700">
                تازه کول
            </a>
            <form action="{{ route('patient-engagement.follow-ups.destroy', $followUp) }}" method="POST" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700" onclick="return confirm('ډاډه یاست چې حذف کړئ؟')">
                    حذف
                </button>
            </form>
            <a href="{{ route('patient-engagement.follow-ups') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600">
                بیرته
            </a>
        </div>
    </div>
</div>
@endsection