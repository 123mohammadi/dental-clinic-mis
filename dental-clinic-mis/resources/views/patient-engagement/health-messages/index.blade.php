@extends('layouts.app')

@section('title', 'روغتیا پیغامونه')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">روغتیا پیغامونه</h1>

        <!-- نوی پیغام اضافه کړئ بټن -->
        <a href="{{ route('patient-engagement.health-messages.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
            نوی پیغام اضافه کړئ 💌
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
                <input type="text" name="search" value="{{ request('search') }}" placeholder="لټون د مریض نوم یا پیغام..."
                        class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <select name="message_type" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">ټول ډولونه</option>
                    <option value="reminder" {{ request('message_type') == 'reminder' ? 'selected' : '' }}>یادونه</option>
                    <option value="follow_up" {{ request('message_type') == 'follow_up' ? 'selected' : '' }}>تعقیب</option>
                    <option value="health_tip" {{ request('message_type') == 'health_tip' ? 'selected' : '' }}>روغتیا ګټورې خبرې</option>
                    <option value="promotion" {{ request('message_type') == 'promotion' ? 'selected' : '' }}>تبلیغات</option>
                </select>
            </div>
            <div>
                <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">ټول حالتونه</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>مسوده</option>
                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>ارسالیز</option>
                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>مهالویش</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex-1">لټون</button>
                <a href="{{ route('patient-engagement.health-messages') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">پاکول</a>
            </div>
        </div>
    </form>

    <!-- Messages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($messages as $message)
            @include('patient-engagement.health-messages._message_card', ['message' => $message])
        @empty
            <div class="col-span-full bg-white p-12 text-center rounded-lg shadow">
                <p class="text-gray-500 text-lg">هیڅ پیغام نشته</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $messages->appends(request()->query())->links() }}
    </div>
</div>
@endsection