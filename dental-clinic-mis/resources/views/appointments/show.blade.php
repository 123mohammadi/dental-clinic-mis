@extends('layouts.app')

@section('title', 'د اپواینټمنټ تفصیل')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-lg rounded-lg p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-center mb-6 text-indigo-700">د اپواینټمنټ تفصیل</h1>

        <div class="space-y-4">
            <div class="flex justify-between border-b pb-2">
                <strong>مریض:</strong>
                <span>{{ $appointment->patient->name }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <strong>ډاکټر:</strong>
                <span>{{ $appointment->doctor->name }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <strong>نیټه:</strong>
                <span>{{ $appointment->appointment_date }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <strong>وخت:</strong>
                <span>{{ $appointment->appointment_time }}</span>
            </div>
            <div class="flex justify-between border-b pb-2">
                <strong>حالت:</strong>
                <span class="px-3 py-1 rounded-full text-white text-sm
                    @if($appointment->status == 'scheduled') bg-blue-500
                    @elseif($appointment->status == 'completed') bg-green-500
                    @else bg-red-500 @endif">
                    {{ $appointment->status == 'scheduled' ? 'Scheduled' : ($appointment->status == 'completed' ? 'Completed' : 'Cancelled') }}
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