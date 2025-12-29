@extends('layouts.app')

@section('title', 'د مریضانو وفاداري پروګرام')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">د مریضانو وفاداري پروګرام</h1>

        <!-- نوی مریض اضافه کړئ بټن -->
        <a href="{{ route('patient-engagement.loyalty.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
            نوی مریض اضافه کړئ 🏆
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
                <input type="text" name="search" value="{{ request('search') }}" placeholder="لټون د مریض نوم یا ID..."
                        class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <select name="level" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">ټول سطحه</option>
                    <option value="bronze" {{ request('level') == 'bronze' ? 'selected' : '' }}>برونز</option>
                    <option value="silver" {{ request('level') == 'silver' ? 'selected' : '' }}>سلفر</option>
                    <option value="gold" {{ request('level') == 'gold' ? 'selected' : '' }}>ګولډ</option>
                    <option value="platinum" {{ request('level') == 'platinum' ? 'selected' : '' }}>پلیټینم</option>
                </select>
            </div>
            <div>
                <input type="number" name="min_points" value="{{ request('min_points') }}" placeholder="لږ تر لږه نمرې"
                        class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex-1">لټون</button>
                <a href="{{ route('patient-engagement.loyalty-dashboard') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">پاکول</a>
            </div>
        </div>
    </form>

    <!-- Loyalty Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($loyaltyMembers as $loyalty)
            @include('patient-engagement.loyalty._loyalty_card', ['loyalty' => $loyalty])
        @empty
            <div class="col-span-full bg-white p-12 text-center rounded-lg shadow">
                <p class="text-gray-500 text-lg">هیڅ مریض په وفاداري پروګرام کې نشته</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $loyaltyMembers->appends(request()->query())->links() }}
    </div>
</div>
@endsection