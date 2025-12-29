@extends('layouts.app')

@section('title', 'د مریضانو وفاداري پروګرام - تفصیلات')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">د وفاداري غړی تفصیلات</h1>
            <div class="flex space-x-2">
                <a href="{{ route('patient-engagement.loyalty.edit', $loyalty) }}"
                   class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 text-sm">
                    تدوین
                </a>
                <a href="{{ route('patient-engagement.loyalty-dashboard') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 text-sm">
                    بیرته
                </a>
            </div>
        </div>

        <div class="p-6">
            <!-- Patient Info -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">د مریض معلومات</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">نوم</p>
                        <p class="font-medium">{{ $loyalty->patient->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">مریض ID</p>
                        <p class="font-medium">{{ $loyalty->patient->patient_id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">تلفن</p>
                        <p class="font-medium">{{ $loyalty->patient->phone }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">ایمیل</p>
                        <p class="font-medium">{{ $loyalty->patient->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Loyalty Info -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">د وفاداري معلومات</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">نمرې</p>
                        <p class="text-2xl font-bold text-indigo-600">{{ $loyalty->points }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">سطح</p>
                        <p class="text-2xl font-bold text-green-600">{{ $loyalty->level }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">حالت</p>
                        <p class="text-2xl font-bold {{ $loyalty->isExpired ? 'text-red-600' : 'text-green-600' }}">
                            {{ $loyalty->isExpired ? 'پای' : 'فعال' }}
                        </p>
                    </div>
                </div>
                @if($loyalty->expiry_date)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600">د پای نیټه</p>
                        <p class="font-medium">{{ $loyalty->expiry_date->format('Y-m-d') }}</p>
                    </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="border-t pt-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">عملونه</h2>
                <form method="POST" action="{{ route('patient-engagement.loyalty.update-tier', $loyalty) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="points" class="block text-sm font-medium text-gray-700 mb-1">نمرې تازه کړئ</label>
                            <input type="number" name="points" id="points" value="{{ $loyalty->points }}" min="0"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="level" class="block text-sm font-medium text-gray-700 mb-1">سطح تازه کړئ</label>
                            <select name="level" id="level"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="Bronze" {{ $loyalty->level == 'Bronze' ? 'selected' : '' }}>برونز</option>
                                <option value="Silver" {{ $loyalty->level == 'Silver' ? 'selected' : '' }}>سلفر</option>
                                <option value="Gold" {{ $loyalty->level == 'Gold' ? 'selected' : '' }}>ګولډ</option>
                                <option value="Platinum" {{ $loyalty->level == 'Platinum' ? 'selected' : '' }}>پلیټینم</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        تازه کړئ
                    </button>
                </form>

                <!-- Delete Form -->
                <form method="POST" action="{{ route('patient-engagement.loyalty.destroy', $loyalty) }}" class="mt-4"
                      onsubmit="return confirm('آیا تاسو ډاډه یاست چې دا وفاداري غړیتوب حذف کړئ؟ دا عمل نه شي بېرته راګرځیدلی.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                        حذف کړئ
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection