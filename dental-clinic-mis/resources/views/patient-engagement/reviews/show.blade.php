@extends('layouts.app')

@section('title', 'بیاکتنه ښودل')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">بیاکتنه ښودل</h1>
        <a href="{{ route('patient-engagement.reviews') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600">
            بیرته
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-8">
        <div class="flex items-start space-x-6">
            @if($review->patient->profile_photo)
                <img src="{{ asset('storage/' . $review->patient->profile_photo) }}" class="h-20 w-20 rounded-full object-cover">
            @else
                <div class="h-20 w-20 rounded-full bg-gray-300 flex items-center justify-center">
                    <span class="text-gray-600 font-bold text-2xl">{{ substr($review->patient->name, 0, 1) }}</span>
                </div>
            @endif

            <div class="flex-1">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $review->patient->name }}</h2>
                        <p class="text-gray-600">{{ $review->patient->phone }}</p>
                    </div>
                    <div class="text-right">
                        <div class="flex items-center mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="text-2xl {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}">⭐</span>
                            @endfor
                            <span class="ml-2 text-lg font-semibold">{{ $review->rating }}/5</span>
                        </div>
                        <p class="text-sm text-gray-500">{{ $review->reviewed_at ? $review->reviewed_at->format('Y-m-d') : 'N/A' }}</p>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">بیاکتنه</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $review->comment }}</p>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <span class="px-3 py-1 text-sm rounded-full {{ !$review->is_anonymous ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ !$review->is_anonymous ? 'عامه' : 'خصوصي' }}
                        </span>
                        <span class="px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-800">
                            {{ $review->language == 'ps' ? 'پښتو' : 'English' }}
                        </span>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('patient-engagement.reviews.edit', $review) }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 text-sm">
                            تازه کول
                        </a>
                        <form action="{{ route('patient-engagement.reviews.destroy', $review) }}" method="POST" class="inline">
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