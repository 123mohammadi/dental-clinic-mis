@extends('layouts.app')

@section('title', 'د ملاقات یادونې')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">د ملاقات یادونې</h1>

        <!-- نوی یادونه اضافه کړئ بټن -->
        <a href="{{ route('patient-engagement.reminders.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
            نوی یادونه اضافه کړئ 🔔
        </a>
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

    <!-- Search and Filters -->
    <form method="GET" class="mb-6 bg-white p-6 rounded-lg shadow">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="لټون د مریض نوم یا یادونې..."
                        class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">ټول حالتونه</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>انتظار</option>
                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>ارسالیز</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>لغوه</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex-1">لټون</button>
                <a href="{{ route('patient-engagement.reminders') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">پاکول</a>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">مریض</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">د ملاقات نېټه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">یادونه نېټه</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">ډول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">حالت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عملونه</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($reminders as $reminder)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                @if($reminder->appointment->patient->profile_photo)
                                    <img src="{{ asset('storage/' . $reminder->appointment->patient->profile_photo) }}" class="h-10 w-10 rounded-full mr-3">
                                @endif
                                <div>
                                    <div class="font-medium">{{ $reminder->appointment->patient->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $reminder->appointment->patient->phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $reminder->appointment->appointment_date->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $reminder->scheduled_at->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($reminder->reminder_type == 'sms')
                                SMS
                            @elseif($reminder->reminder_type == 'email')
                                ایمیل
                            @else
                                فون
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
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
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <a href="{{ route('patient-engagement.reminders.show', $reminder) }}" class="text-indigo-600 hover:underline mr-2">ښودل</a>
                            <a href="{{ route('patient-engagement.reminders.edit', $reminder) }}" class="text-yellow-600 hover:underline mr-2">تازه کول</a>
                            <form action="{{ route('patient-engagement.reminders.destroy', $reminder) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('ډاډه یاست چې حذف کړئ؟')">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">هیڅ یادونه نشته</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $reminders->appends(request()->query())->links() }}
    </div>
</div>
@endsection