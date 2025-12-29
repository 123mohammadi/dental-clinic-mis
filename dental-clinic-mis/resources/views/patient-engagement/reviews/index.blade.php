@extends('layouts.app')

@section('title', 'د مریضانو بیاکتنې')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">د مریضانو بیاکتنې</h1>

        <!-- نوی بیاکتنه اضافه کړئ بټن -->
        <a href="{{ route('patient-engagement.reviews.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
            نوی بیاکتنه اضافه کړئ ⭐
        </a>
    </div>

    <!-- Success Notification -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search and Filters -->
    <form method="GET" class="mb-6 bg-white p-6 rounded-lg shadow">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="لټون د مریض نوم یا بیاکتنې..."
                        class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <select name="rating" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">ټولې نمرې</option>
                    <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5)</option>
                    <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ (4)</option>
                    <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ (3)</option>
                    <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>⭐⭐ (2)</option>
                    <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>⭐ (1)</option>
                </select>
            </div>
            <div>
                <select name="is_public" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">ټول</option>
                    <option value="1" {{ request('is_public') == '1' ? 'selected' : '' }}>عامه</option>
                    <option value="0" {{ request('is_public') == '0' ? 'selected' : '' }}>خصوصي</option>
                </select>
            </div>
            <div>
                <select name="language" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">ټولې ژبې</option>
                    <option value="en" {{ request('language') == 'en' ? 'selected' : '' }}>English</option>
                    <option value="ps" {{ request('language') == 'ps' ? 'selected' : '' }}>پښتو</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex-1">لټون</button>
                <a href="{{ route('patient-engagement.reviews') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">پاکول</a>
            </div>
        </div>
    </form>

    <!-- Reviews Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($reviews as $review)
            @include('patient-engagement.reviews._review_card', ['review' => $review])
        @empty
            <div class="col-span-full bg-white p-12 text-center rounded-lg shadow">
                <p class="text-gray-500 text-lg">هیڅ بیاکتنه نشته</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $reviews->appends(request()->query())->links() }}
    </div>
</div>
@endsection