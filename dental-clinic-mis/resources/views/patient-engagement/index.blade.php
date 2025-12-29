@extends('layouts.app')

@section('title', 'د مریضانو ښکیلتیا')

@section('content')
<div class="space-y-8">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-clinic-700 mb-2">د مریضانو ښکیلتیا او تعقیب</h1>
        <p class="text-lg text-gray-600">د مریضانو یادونې، تعقیب، بیاکتنې او نور مدیریت کړئ</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Reminders -->
        <div class="bg-gradient-to-br from-clinic-500 to-clinic-700 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-clinic-100 text-sm font-medium">یادونې</p>
                    <p class="text-4xl font-bold mt-2">{{ $pendingReminders ?? 0 }}</p>
                    <p class="text-clinic-100 text-xs mt-2">فعال یادونې</p>
                </div>
                <div class="text-6xl opacity-30">🔔</div>
            </div>
            <a href="{{ route('patient-engagement.reminders') }}" class="block mt-4 bg-white text-clinic-700 px-4 py-2 rounded-lg text-center hover:bg-gray-100">ښودل</a>
        </div>

        <!-- Follow-ups -->
        <div class="bg-gradient-to-br from-clinic-600 to-clinic-800 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-clinic-100 text-sm font-medium">تعقیب</p>
                    <p class="text-4xl font-bold mt-2">{{ $pendingFollowUps ?? 0 }}</p>
                    <p class="text-clinic-100 text-xs mt-2">فعال تعقیب</p>
                </div>
                <div class="text-6xl opacity-30">📋</div>
            </div>
            <a href="{{ route('patient-engagement.follow-ups') }}" class="block mt-4 bg-white text-clinic-700 px-4 py-2 rounded-lg text-center hover:bg-gray-100">ښودل</a>
        </div>

        <!-- Reviews -->
        <div class="bg-gradient-to-br from-clinic-500 to-clinic-700 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-clinic-100 text-sm font-medium">بیاکتنې</p>
                    <p class="text-4xl font-bold mt-2">{{ $totalReviews ?? 0 }}</p>
                    <p class="text-clinic-100 text-xs mt-2">د مریضانو بیاکتنې</p>
                </div>
                <div class="text-6xl opacity-30">⭐</div>
            </div>
            <a href="{{ route('patient-engagement.reviews') }}" class="block mt-4 bg-white text-clinic-700 px-4 py-2 rounded-lg text-center hover:bg-gray-100">ښودل</a>
        </div>

        <!-- Health Messages -->
        <div class="bg-gradient-to-br from-clinic-600 to-clinic-800 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-clinic-100 text-sm font-medium">روغتیا پیغامونه</p>
                    <p class="text-4xl font-bold mt-2">{{ $sentHealthMessages ?? 0 }}</p>
                    <p class="text-clinic-100 text-xs mt-2">ارسالیز پیغامونه</p>
                </div>
                <div class="text-6xl opacity-30">💌</div>
            </div>
            <a href="{{ route('patient-engagement.health-messages') }}" class="block mt-4 bg-white text-clinic-700 px-4 py-2 rounded-lg text-center hover:bg-gray-100">ښودل</a>
        </div>

        <!-- Loyalty -->
        <div class="bg-gradient-to-br from-clinic-500 to-clinic-700 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-clinic-100 text-sm font-medium">وفاداري پروګرام</p>
                    <p class="text-4xl font-bold mt-2">{{ $activeLoyaltyMembers ?? 0 }}</p>
                    <p class="text-clinic-100 text-xs mt-2">فعال مریضان</p>
                </div>
                <div class="text-6xl opacity-30">🏆</div>
            </div>
            <a href="{{ route('patient-engagement.loyalty-dashboard') }}" class="block mt-4 bg-white text-clinic-700 px-4 py-2 rounded-lg text-center hover:bg-gray-100">ښودل</a>
        </div>

        <!-- Missed Appointments -->
        <div class="bg-gradient-to-br from-clinic-700 to-clinic-900 text-white p-6 rounded-2xl shadow-xl transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-clinic-100 text-sm font-medium">بې ځایه ملاقاتونه</p>
                    <p class="text-4xl font-bold mt-2">{{ $missedAppointments ?? 0 }}</p>
                    <p class="text-clinic-100 text-xs mt-2">د تعقیب ضرورت</p>
                </div>
                <div class="text-6xl opacity-30">❌</div>
            </div>
            <a href="{{ route('patient-engagement.missed-appointments') }}" class="block mt-4 bg-white text-clinic-700 px-4 py-2 rounded-lg text-center hover:bg-gray-100">ښودل</a>
        </div>
    </div>
</div>
@endsection