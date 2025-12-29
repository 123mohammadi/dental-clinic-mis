@props(['loyalty'])

<div class="bg-white p-6 rounded-lg shadow-md border border-gray-200 hover:shadow-lg transition-shadow">
    <div class="flex items-start justify-between mb-4">
        <div class="flex items-center">
            @if($loyalty->patient->profile_photo)
                <img src="{{ asset('storage/' . $loyalty->patient->profile_photo) }}" class="h-12 w-12 rounded-full mr-4">
            @else
                <div class="h-12 w-12 rounded-full bg-gray-300 mr-4 flex items-center justify-center">
                    <span class="text-gray-600 font-bold">{{ substr($loyalty->patient->name, 0, 1) }}</span>
                </div>
            @endif
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $loyalty->patient->name }}</h3>
                <p class="text-sm text-gray-600">{{ $loyalty->patient->phone }}</p>
                <p class="text-sm text-gray-500">مریض ID: {{ $loyalty->patient->patient_id }}</p>
            </div>
        </div>
        <div class="text-right">
            <span class="px-3 py-1 text-sm rounded-full
                @if($loyalty->level == 'platinum') bg-purple-100 text-purple-800
                @elseif($loyalty->level == 'gold') bg-yellow-100 text-yellow-800
                @elseif($loyalty->level == 'silver') bg-gray-100 text-gray-800
                @else bg-orange-100 text-orange-800
                @endif">
                @if($loyalty->level == 'platinum') پلیټینم
                @elseif($loyalty->level == 'gold') ګولډ
                @elseif($loyalty->level == 'silver') سلفر
                @else برونز
                @endif
            </span>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div class="text-center">
            <p class="text-2xl font-bold text-indigo-600">{{ $loyalty->points }}</p>
            <p class="text-sm text-gray-600">نمرې</p>
        </div>
        <div class="text-center">
            <p class="text-2xl font-bold text-green-600">AFN {{ number_format($loyalty->total_spent ?? 0) }}</p>
            <p class="text-sm text-gray-600">ټول مصرف</p>
        </div>
    </div>

    <div class="mb-4">
        <p class="text-sm text-gray-700">
            <strong>وروستی ملاقات:</strong>
            @if($loyalty->last_visit)
                {{ $loyalty->last_visit->format('Y-m-d') }}
            @else
                هیڅ
            @endif
        </p>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('patient-engagement.loyalty.show', $loyalty) }}" class="flex-1 text-center bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm font-medium">ښودل</a>
        <a href="{{ route('patient-engagement.loyalty.edit', $loyalty) }}" class="flex-1 text-center bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 text-sm font-medium">تازه کول</a>
    </div>
</div>