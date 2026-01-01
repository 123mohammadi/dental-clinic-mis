@extends('layouts.app')

@section('title', 'د اپواینټمنټ تفصیل')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-lg rounded-lg p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-center mb-6 text-indigo-700">د اپواینټمنټ تفصیل</h1>

        <div class="space-y-4">
            <div class="flex justify-between border-b pb-2">
                <strong>مریض:</strong>
                <span>{{ $appointment->patient ? $appointment->patient->name : 'Unknown Patient' }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <strong>ډاکټر:</strong>
                <span>{{ $appointment->doctor ? $appointment->doctor->name : 'Unknown Doctor' }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <strong>نیټه:</strong>
                <span>{{ $appointment->appointment_date }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <strong>وخت:</strong>
                <span>{{ $appointment->start_time }} - {{ $appointment->end_time }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <strong>حالت:</strong>
                <span class="px-3 py-1 rounded-full text-white text-sm
                    @if($appointment->status == 'scheduled') bg-blue-500
                    @elseif($appointment->status == 'completed') bg-green-500
                    @elseif($appointment->status == 'canceled') bg-red-500
                    @else bg-gray-500 @endif">
                    @if($appointment->status == 'scheduled') Scheduled
                    @elseif($appointment->status == 'completed') Completed
                    @elseif($appointment->status == 'canceled') Cancelled
                    @elseif($appointment->status == 'no_show') No Show
                    @else {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                    @endif
                </span>
            </div>
            @if($appointment->notes)
            <div class="flex justify-between border-b pb-2">
                <strong>نوټس:</strong>
                <span>{{ $appointment->notes }}</span>
            </div>
            @endif
            <div class="flex justify-between">
                <strong>جوړ شوی په:</strong>
                <span>{{ $appointment->created_at->format('Y-m-d H:i') }}</span>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('appointments.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                بیرته لیست ته
            </a>
            <a href="{{ route('appointments.edit', $appointment) }}" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 mr-4">
                ایډیټ کړئ
            </a>
        </div>
    </div>
</div>
@endsection