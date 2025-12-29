@extends('layouts.app')

@section('title', 'فالو اپ یادونې')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-indigo-600 text-white p-6">
            <h1 class="text-3xl font-bold text-center">فالو اپ یادونې</h1>
            <p class="text-center mt-2">ټریټمنټونه چې فالو اپ ته اړتیا لري</p>
        </div>

        <div class="p-6">
            @if($reminders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    مریض
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ټریټمنټ
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ډاکټر
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    فالو اپ نیټه
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ورځې پاتې
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    عملیات
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($reminders as $reminder)
                                <tr class="hover:bg-gray-50 {{ $reminder->follow_up_date->isPast() ? 'bg-red-50' : ($reminder->follow_up_date->diffInDays() <= 1 ? 'bg-yellow-50' : '') }}">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <a href="{{ route('patients.show', $reminder->patient) }}" class="text-indigo-600 hover:underline">
                                            {{ $reminder->patient->name }}
                                        </a>
                                        <br>
                                        <small class="text-gray-500">{{ $reminder->patient->phone }}</small>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{ $reminder->treatmentType->name }}
                                        <br>
                                        <small class="text-gray-500">{{ $reminder->procedure_type_label }}</small>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{ $reminder->doctor->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{ $reminder->follow_up_date->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($reminder->follow_up_date->isPast())
                                            <span class="text-red-600 font-semibold">{{ $reminder->follow_up_date->diffInDays() }} ورځې تېرې شوې</span>
                                        @else
                                            <span class="text-green-600">{{ $reminder->follow_up_date->diffInDays() }} ورځې پاتې</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                        <a href="{{ route('treatments.show', $reminder) }}" class="text-indigo-600 hover:underline ml-4">
                                            تفصیل
                                        </a>
                                        <a href="{{ route('patients.show', $reminder->patient) }}" class="text-green-600 hover:underline ml-4">
                                            مریض
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 bg-blue-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">یادونه:</h3>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• <strong class="text-red-600">سورې لیکې:</strong> فالو اپ نیټه تېرې شوې</li>
                        <li>• <strong class="text-yellow-600">زردې لیکې:</strong> فالو اپ نن یا سبا</li>
                        <li>• عادي لیکې: فالو اپ راتلونکې اونۍ کې</li>
                    </ul>
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <p class="text-xl">هیڅ فالو اپ یادونه نشته</p>
                    <p class="mt-4">ټول فالو اپونه بشپړ شوي دي</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection