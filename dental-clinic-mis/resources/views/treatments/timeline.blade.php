@extends('layouts.app')

@section('title', 'ټریټمنټ ټایم لائن - ' . $patient->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-lg rounded-lg p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-700">ټریټمنټ ټایم لائن</h1>
            <div class="flex gap-4">
                <a href="{{ route('patients.show', $patient) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    بیرته مریض ته
                </a>
                <a href="{{ route('treatments.export.pdf', $patient) }}" target="_blank" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    PDF چاپ
                </a>
            </div>
        </div>

        <div class="mb-6 bg-gray-50 p-4 rounded-lg">
            <h2 class="text-xl font-semibold mb-2">{{ $patient->name }}</h2>
            <p class="text-gray-600">تلیفون: {{ $patient->phone }}</p>
            <p class="text-gray-600">پتہ: {{ $patient->address }}</p>
        </div>

        @if($treatments->count() > 0)
            <div class="relative">
                <!-- Timeline line -->
                <div class="absolute right-8 top-0 bottom-0 w-0.5 bg-indigo-200"></div>

                <div class="space-y-8">
                    @foreach($treatments as $treatment)
                        <div class="relative flex items-start">
                            <!-- Timeline dot -->
                            <div class="absolute right-6 w-4 h-4 bg-indigo-600 rounded-full border-4 border-white shadow"></div>

                            <!-- Content -->
                            <div class="mr-16 bg-white border border-gray-200 rounded-lg p-6 shadow-sm hover:shadow-md transition w-full">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ $treatment->treatmentType->name }}
                                        </h3>
                                        <p class="text-sm text-gray-600">{{ $treatment->procedure_type_label }}</p>
                                    </div>
                                    <div class="text-left">
                                        <span class="px-3 py-1 text-sm rounded-full
                                            {{ $treatment->status === 'completed' ? 'bg-green-100 text-green-800' :
                                               ($treatment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $treatment->status)) }}
                                        </span>
                                        <p class="text-sm text-gray-500 mt-1">{{ $treatment->treatment_date->format('Y-m-d') }}</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <p class="text-sm text-gray-600"><strong>ډاکټر:</strong> {{ $treatment->doctor->name }}</p>
                                        @if($treatment->cost)
                                            <p class="text-sm text-gray-600"><strong>لګښت:</strong> {{ number_format($treatment->cost, 2) }} AFN</p>
                                        @endif
                                        @if($treatment->follow_up_date)
                                            <p class="text-sm text-gray-600"><strong>فالو اپ:</strong> {{ $treatment->follow_up_date->format('Y-m-d') }}</p>
                                        @endif
                                    </div>
                                    <div>
                                        @if($treatment->medications)
                                            <p class="text-sm text-gray-600"><strong>درمل:</strong> {{ $treatment->medications }}</p>
                                        @endif
                                        @if($treatment->appointment)
                                            <p class="text-sm text-gray-600"><strong>اپواینټمنټ:</strong> {{ $treatment->appointment->appointment_date }}</p>
                                        @endif
                                    </div>
                                </div>

                                @if($treatment->notes)
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-700"><strong>نوټس:</strong></p>
                                        <p class="text-sm bg-gray-50 p-3 rounded">{{ $treatment->notes }}</p>
                                    </div>
                                @endif

                                @if($treatment->images && count($treatment->images) > 0)
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-700 mb-2"><strong>عکسونه:</strong></p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($treatment->images as $image)
                                                <img src="{{ asset('storage/' . $image) }}" alt="Treatment Image" class="w-20 h-20 object-cover rounded border">
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <div class="flex justify-end">
                                    <a href="{{ route('treatments.show', $treatment) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">
                                        تفصیلات وګورئ →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center py-12 text-gray-500">
                <p class="text-xl">هیڅ ټریټمنټ ثبت شوی نه دی</p>
                <p class="mt-4">
                    <a href="{{ route('treatments.create', $patient) }}" class="text-indigo-600 hover:underline">
                        نوی ټریټمنټ اضافه کړئ
                    </a>
                </p>
            </div>
        @endif
    </div>
</div>
@endsection