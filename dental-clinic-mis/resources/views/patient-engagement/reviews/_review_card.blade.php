@props(['review'])

<div class="bg-white p-6 rounded-lg shadow-md border border-gray-200 hover:shadow-lg transition-shadow">
    <div class="flex items-start justify-between mb-4">
        <div class="flex items-center">
            @if($review->patient->profile_photo)
                <img src="{{ asset('storage/' . $review->patient->profile_photo) }}" class="h-12 w-12 rounded-full mr-4">
            @else
                <div class="h-12 w-12 rounded-full bg-gray-300 mr-4 flex items-center justify-center">
                    <span class="text-gray-600 font-bold">{{ substr($review->patient->name, 0, 1) }}</span>
                </div>
            @endif
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $review->patient->name }}</h3>
                <p class="text-sm text-gray-600">{{ $review->patient->phone }}</p>
                <p class="text-sm text-gray-500">{{ $review->reviewed_at ? $review->reviewed_at->format('Y-m-d') : 'N/A' }}</p>
            </div>
        </div>
        <div class="text-right">
            <div class="flex items-center mb-1">
                @for($i = 1; $i <= 5; $i++)
                    <span class="text-lg {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}">⭐</span>
                @endfor
            </div>
            <span class="text-sm font-medium">{{ $review->rating }}/5</span>
        </div>
    </div>

    <div class="mb-4">
        <p class="text-gray-700">{{ Str::limit($review->comment, 150) }}</p>
    </div>

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="px-2 py-1 text-xs rounded-full {{ !$review->is_anonymous ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                {{ !$review->is_anonymous ? 'عامه' : 'خصوصي' }}
            </span>
            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                {{ $review->language == 'ps' ? 'پښتو' : 'English' }}
            </span>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('patient-engagement.reviews.show', $review) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">ښودل</a>
            <a href="{{ route('patient-engagement.reviews.edit', $review) }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">تازه کول</a>
        </div>
    </div>
</div>