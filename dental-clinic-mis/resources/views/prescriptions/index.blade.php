@extends('layouts.app')

@section('title', 'د نسخې لیست - ' . $patient->name)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">د نسخې لیست</h1>
            <p class="text-gray-600">مریض: {{ $patient->name }} (ID: {{ $patient->patient_id }})</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('patients.show', $patient) }}"
               class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                بیرته مریض ته
            </a>
            <a href="{{ route('patients.prescriptions.create', $patient) }}"
               class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition whitespace-nowrap">
                نوی نسخه اضافه کړئ 💊
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr class="text-right text-xs font-semibold text-gray-600">
                    <th class="px-4 py-3">نسخه ID</th>
                    <th class="px-4 py-3">ډاکټر</th>
                    <th class="px-4 py-3">درملنه</th>
                    <th class="px-4 py-3">د نسخې نیټه</th>
                    <th class="px-4 py-3">حالت</th>
                    <th class="px-4 py-3">عملونه</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($prescriptions as $prescription)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono">#{{ $prescription->id }}</td>
                        <td class="px-4 py-3">{{ $prescription->doctor->name ?? 'نامعلوم' }}</td>
                        <td class="px-4 py-3">
                            @if($prescription->treatment)
                                {{ $prescription->treatment->treatmentType->name ?? 'نامعلوم' }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $prescription->prescription_date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">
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
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('patients.prescriptions.show', [$patient, $prescription]) }}"
                               class="text-indigo-600 hover:underline">ښودل</a>
                            |
                            <a href="{{ route('patients.prescriptions.edit', [$patient, $prescription]) }}"
                               class="text-yellow-600 hover:underline">تازه</a>
                            |
                            <a href="{{ route('patients.prescriptions.print', [$patient, $prescription]) }}"
                               class="text-green-600 hover:underline" target="_blank">چاپ</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-gray-500">
                            هیڅ نسخه نشته
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $prescriptions->links() }}
    </div>
</div>
@endsection