@extends('layouts.app')

@section('title', 'د ' . $treatment->patient->name . ' ټریټمنټ تفصیل')

@section('content')
<div class="container mx-auto px-4 py-8" id="treatment-print">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg shadow-lg p-6 mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">د {{ $treatment->patient->name }} ټریټمنټ ریکارډ</h1>
                <p class="text-indigo-100">ټریټمنټ ID: #{{ $treatment->id }} • نیټه: {{ $treatment->treatment_date->format('Y-m-d') }}</p>
            </div>
            <div class="flex gap-3">
                <button onclick="window.print()" class="bg-white text-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-50 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    پرنټ
                </button>
                <a href="{{ route('treatments.export.pdf', $treatment->patient) }}" target="_blank" class="bg-white text-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-50 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    PDF
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Treatment Details Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        د ټریټمنټ تفصیلات
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-1">پروسیجر ډول</label>
                                <p class="text-lg font-semibold text-gray-900">{{ $treatment->treatmentType->name }}</p>
                                <p class="text-sm text-indigo-600">{{ $treatment->procedure_type_label }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-1">ډاکټر</label>
                                <p class="text-lg font-semibold text-gray-900">{{ $treatment->doctor->name }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-1">حالت</label>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                    {{ $treatment->status === 'completed' ? 'bg-green-100 text-green-800' :
                                       ($treatment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                    {{ ucfirst(str_replace('_', ' ', $treatment->status)) }}
                                </span>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-1">ټریټمنټ نیټه</label>
                                <p class="text-lg font-semibold text-gray-900">{{ $treatment->treatment_date->format('l, F j, Y') }}</p>
                                <p class="text-sm text-gray-500">{{ $treatment->created_at->diffForHumans() }}</p>
                            </div>

                            @if($treatment->cost)
                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-1">لګښت</label>
                                <p class="text-lg font-semibold text-green-600">{{ number_format($treatment->cost, 2) }} AFN</p>
                            </div>
                            @endif

                            @if($treatment->follow_up_date)
                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-1">فالو اپ نیټه</label>
                                <p class="text-lg font-semibold text-blue-600">{{ $treatment->follow_up_date->format('l, F j, Y') }}</p>
                                @if($treatment->follow_up_date->isPast())
                                    <span class="text-sm text-red-600">تېر شوی</span>
                                @else
                                    <span class="text-sm text-green-600">{{ $treatment->follow_up_date->diffInDays() }} ورځې پاتې</span>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>

                    @if($treatment->appointment)
                    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-medium text-blue-900 mb-2">اړوند اپواینټمنټ</h4>
                        <p class="text-blue-800">نیټه: {{ $treatment->appointment->appointment_date }}</p>
                        <p class="text-blue-800">وخت: {{ $treatment->appointment->start_time }} - {{ $treatment->appointment->end_time }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Notes Section -->
            @if($treatment->notes || $treatment->medications)
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        نوټس او درمل
                    </h2>
                </div>
                <div class="p-6">
                    @if($treatment->medications)
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-600 mb-2">درمل او نسخې</label>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $treatment->medications }}</p>
                        </div>
                    </div>
                    @endif

                    @if($treatment->notes)
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-2">کلینیکي نوټس</label>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-900 whitespace-pre-wrap">{{ $treatment->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Images Section -->
            @if($treatment->images && count($treatment->images) > 0)
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        عکسونه او X-ray ({{ count($treatment->images) }})
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($treatment->images as $image)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $image) }}"
                                 alt="Treatment Image"
                                 class="w-full h-48 object-cover rounded-lg shadow-md border border-gray-200 cursor-pointer hover:shadow-lg transition"
                                 onclick="openModal('{{ asset('storage/' . $image) }}')">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition rounded-lg flex items-center justify-center">
                                <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Patient Info Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">د مریض معلومات</h3>
                </div>
                <div class="p-6">
                    <div class="text-center mb-4">
                        @if($treatment->patient->profile_photo)
                        <img src="{{ asset('storage/' . $treatment->patient->profile_photo) }}"
                             alt="Profile"
                             class="w-20 h-20 rounded-full mx-auto mb-3 object-cover border-4 border-indigo-200">
                        @else
                        <div class="w-20 h-20 rounded-full mx-auto mb-3 bg-gray-200 border-4 border-indigo-200 flex items-center justify-center">
                            <span class="text-xl text-gray-500">{{ strtoupper(substr($treatment->patient->name, 0, 2)) }}</span>
                        </div>
                        @endif
                        <h4 class="font-semibold text-gray-900">{{ $treatment->patient->name }}</h4>
                        <p class="text-sm text-gray-600">{{ $treatment->patient->phone }}</p>
                    </div>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">مریض ID:</span>
                            <span class="font-medium">{{ $treatment->patient->patient_id ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">عمر:</span>
                            <span class="font-medium">{{ $treatment->patient->age ?? 'N/A' }} کلن</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">جنس:</span>
                            <span class="font-medium">{{ $treatment->patient->gender == 'male' ? 'نارینه' : ($treatment->patient->gender == 'female' ? 'ښځینه' : 'نور') }}</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t">
                        <a href="{{ route('patients.show', $treatment->patient) }}"
                           class="w-full bg-indigo-600 text-white text-center py-2 px-4 rounded-lg hover:bg-indigo-700 transition block">
                            بشپړ پروفایل وګورئ
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">عملیات</h3>
                </div>
                <div class="p-6 space-y-3">
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'doctor')
                    <a href="{{ route('treatments.edit', $treatment) }}"
                       class="w-full bg-yellow-600 text-white text-center py-2 px-4 rounded-lg hover:bg-yellow-700 transition block">
                        ایډیټ کړئ
                    </a>
                    @endif

                    <a href="{{ route('treatments.timeline', $treatment->patient) }}"
                       class="w-full bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition block">
                        ټایم لائن وګورئ
                    </a>

                    <a href="{{ route('patients.show', $treatment->patient) }}"
                       class="w-full bg-gray-600 text-white text-center py-2 px-4 rounded-lg hover:bg-gray-700 transition block">
                        بیرته مریض ته
                    </a>
                </div>
            </div>

            <!-- Treatment History -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">د مریض نور ټریټمنټونه</h3>
                </div>
                <div class="p-6">
                    @php
                        $otherTreatments = $treatment->patient->treatments()->where('id', '!=', $treatment->id)->latest()->take(3)->get();
                    @endphp

                    @if($otherTreatments->count() > 0)
                        <div class="space-y-3">
                            @foreach($otherTreatments as $other)
                            <a href="{{ route('treatments.show', $other) }}" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <div class="font-medium text-gray-900">{{ $other->treatmentType->name }}</div>
                                <div class="text-sm text-gray-600">{{ $other->treatment_date->format('M j, Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $other->procedure_type_label }}</div>
                            </a>
                            @endforeach
                        </div>
                        <div class="mt-4 pt-4 border-t">
                            <a href="{{ route('treatments.timeline', $treatment->patient) }}"
                               class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                ټول تاریخ وګورئ →
                            </a>
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">نور ټریټمنټونه نشته</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center p-4" onclick="closeModal()">
    <div class="relative max-w-4xl max-h-full">
        <img id="modalImage" src="" alt="Treatment Image" class="max-w-full max-h-full object-contain">
        <button onclick="closeModal()" class="absolute top-4 right-4 bg-white rounded-full p-2 shadow-lg hover:bg-gray-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>

<style>
    @media print {
        body * { visibility: hidden; }
        #treatment-print, #treatment-print * { visibility: visible; }
        #treatment-print { position: absolute; left: 0; top: 0; width: 100%; }
        .no-print { display: none !important; }
    }
</style>

<script>
function openModal(imageSrc) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('imageModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('imageModal').classList.add('hidden');
}
</script>
@endsection