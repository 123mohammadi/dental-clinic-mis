@extends('layouts.app')

@section('title', 'نسخه ښودل - ' . $patient->name)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold">نسخه ښودل</h1>
            <p class="text-gray-600">مریض: {{ $patient->name }} (ID: {{ $patient->patient_id }})</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('patients.prescriptions.print', [$patient, $prescription]) }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700" target="_blank">
                چاپ کړئ 🖨️
            </a>
            <a href="{{ route('patients.prescriptions.edit', [$patient, $prescription]) }}"
               class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                تازه کړئ
            </a>
            <a href="{{ route('patients.prescriptions.index', $patient) }}"
               class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                بیرته لیست ته
            </a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-8">
        <!-- Prescription Header -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <h3 class="text-lg font-semibold mb-4">د نسخې معلومات</h3>
                <div class="space-y-2">
                    <p><strong>نسخه ID:</strong> #{{ $prescription->id }}</p>
                    <p><strong>ډاکټر:</strong> {{ $prescription->doctor->name ?? 'نامعلوم' }}</p>
                    <p><strong>درملنه:</strong>
                        @if($prescription->treatment)
                            {{ $prescription->treatment->treatmentType->name ?? 'نامعلوم' }}
                        @else
                            -
                        @endif
                    </p>
                    <p><strong>د نسخې نیټه:</strong> {{ $prescription->prescription_date->format('Y-m-d') }}</p>
                    <p><strong>حالت:</strong>
                        <span class="px-2 py-1 text-xs rounded-full
                            @if($prescription->status == 'active') bg-green-100 text-green-800
                            @elseif($prescription->status == 'archived') bg-gray-100 text-gray-800
                            @elseif($prescription->status == 'printed') bg-blue-100 text-blue-800
                            @endif">
                            @if($prescription->status == 'active') فعال
                            @elseif($prescription->status == 'archived') آرشیف
                            @elseif($prescription->status == 'printed') چاپ شوی
                            @endif
                        </span>
                    </p>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-4">د مریض معلومات</h3>
                <div class="space-y-2">
                    <p><strong>نوم:</strong> {{ $patient->name }}</p>
                    <p><strong>ID:</strong> {{ $patient->patient_id }}</p>
                    <p><strong>عمر:</strong> {{ $patient->age ?? 'نامعلوم' }}</p>
                    <p><strong>جنس:</strong>
                        @if($patient->gender == 'male') نارینه
                        @elseif($patient->gender == 'female') ښځینه
                        @else نور
                        @endif
                    </p>
                    <p><strong>فون:</strong> {{ $patient->phone }}</p>
                </div>
            </div>
        </div>

        <!-- Medicines -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold mb-4">درمل</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">نوم</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">مقدار</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">د اخیستلو طریقه</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">د ورځو شمیر</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500">لارښوونې</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($prescription->medications as $medicine)
                            <tr>
                                <td class="px-4 py-3">{{ $medicine['name'] }}</td>
                                <td class="px-4 py-3">{{ $medicine['dosage'] }}</td>
                                <td class="px-4 py-3">{{ $medicine['frequency'] }}</td>
                                <td class="px-4 py-3">{{ $medicine['duration'] }}</td>
                                <td class="px-4 py-3">{{ $medicine['instructions'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Notes -->
        @if($prescription->notes)
            <div class="mb-8">
                <h3 class="text-lg font-semibold mb-4">اضافي لارښوونې</h3>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="whitespace-pre-wrap">{{ $prescription->notes }}</p>
                </div>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex gap-4 pt-6 border-t">
            <form method="POST" action="{{ route('patients.prescriptions.destroy', [$patient, $prescription]) }}"
                  onsubmit="return confirm('آیا مطمئن یاست چې دا نسخه حذف کړئ؟')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    حذف کړئ
                </button>
            </form>
        </div>
    </div>
</div>
@endsection