@extends('layouts.app') {{-- Extend د اصلي layout --}}

@section('title', 'د مریض تفصیلات: ' . $patient->name)

@section('content')
    <div class="container mx-auto px-4 py-6">
        {{-- Title --}}
        <h1 class="text-3xl font-bold mb-6 text-clinic-700 text-center">
            د مریض تفصیلات: <?php echo e($patient->name); ?>
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Profile Photo and Basic Info --}}
            <div class="md:col-span-1">
                <div class="bg-white shadow-lg rounded-lg p-6 text-center">
                    @if ($patient->profile_photo)
                        <img src="{{ asset('storage/' . $patient->profile_photo) }}"
                             alt="Profile"
                             class="w-64 h-64 rounded-full mx-auto mb-4 object-cover border-4 border-clinic-200">
                    @else
                        <div class="w-64 h-64 rounded-full mx-auto mb-4 bg-gray-200 border-4 border-clinic-200 flex items-center justify-center">
                            <span class="text-4xl text-gray-500">{{ strtoupper(substr($patient->name, 0, 2)) }}</span>
                        </div>
                    @endif

                    <h2 class="text-xl font-semibold"><?php echo e($patient->name); ?></h2>
                    <p class="text-gray-600 mt-2">مریض ID: {{ $patient->patient_id ?? 'N/A' }}</p>
                    <p class="text-gray-600">عمر: {{ $patient->age ?? 'N/A' }} کلن</p>
                    <p class="text-gray-600">فون: {{ $patient->phone }}</p>
                    <p class="text-gray-600">ایمیل: {{ $patient->email }}</p>
                    @if($patient->whatsapp_number)
                        <p class="text-gray-600">
                            WhatsApp:
                            <a href="{{ $patient->getWhatsAppUrl() }}" target="_blank"
                               class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full hover:bg-green-200 transition-colors ml-2">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                {{ $patient->whatsapp_number }}
                            </a>
                        </p>
                    @endif
                    @if($patient->qr_code)
                        <img src="{{ asset('storage/' . $patient->qr_code) }}" alt="QR Code" class="w-20 h-20 mx-auto mt-2">
                    @endif

                    <!-- Quick Actions -->
                    <div class="mt-4 space-y-2">
                        @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                            <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="block w-full bg-clinic-600 text-white text-center py-2 px-4 rounded hover:bg-clinic-700 transition flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                نوی اپواینټمنټ
                            </a>
                        @endif
                        @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                            <a href="{{ route('billing.create', ['patient_id' => $patient->id]) }}" class="block w-full bg-clinic-600 text-white text-center py-2 px-4 rounded hover:bg-clinic-700 transition flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                نوی بلینګ
                            </a>
                        @endif
                        <a href="{{ route('patients.edit', $patient) }}" class="block w-full bg-yellow-600 text-white text-center py-2 px-4 rounded hover:bg-yellow-700 transition flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            معلومات تازه کړئ
                        </a>
                    </div>
                </div>
            </div>

            {{-- Detailed Info --}}
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4 text-clinic-600">نور تفصیلات</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <p><strong>پته:</strong> {{ $patient->address ?? 'نشته' }}</p>
                        <p><strong>جنس:</strong> {{ $patient->gender == 'male' ? 'نارینه' : ($patient->gender == 'female' ? 'ښځینه' : 'نور') }}</p>
                        <p><strong>د وینې ګروپ:</strong> {{ $patient->blood_type ?? 'نشته' }}</p>
                        <p><strong>الرجي:</strong> {{ $patient->allergies ?? 'نشته' }}</p>
                        <p><strong>مزمن ناروغۍ:</strong> {{ $patient->chronic_diseases ?? 'نشته' }}</p>
                        <p><strong>د دېنټل تاریخچه:</strong> {{ $patient->dental_history ?? 'نشته' }}</p>
                        <p><strong>بیړنی تماس:</strong> {{ $patient->emergency_contact ?? 'نشته' }}</p>
                        <p><strong>د بیړني تماس فون:</strong> {{ $patient->emergency_phone ?? 'نشته' }}</p>
                        <p><strong>حالت:</strong> <span class="px-2 py-1 text-xs rounded-full {{ $patient->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $patient->status == 'active' ? 'فعال' : 'غیر فعال' }}</span></p>
                    </div>
                </div>

                {{-- EHR Section --}}
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4 text-clinic-600 flex items-center gap-2">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        طبي معلومات (EHR)
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Emergency Contact Details -->
                        <div class="space-y-3">
                            <h4 class="font-semibold text-gray-900 border-b pb-2">د بیړني حالت معلومات</h4>
                            <p><strong>اړیکه:</strong> {{ $patient->emergency_contact_relationship ?? 'نشته' }}</p>
                            <p><strong>پته:</strong> {{ $patient->emergency_contact_address ?? 'نشته' }}</p>
                        </div>

                        <!-- Current Medications -->
                        @if($patient->current_medications)
                        <div class="space-y-3">
                            <h4 class="font-semibold text-gray-900 border-b pb-2">اوسنی درمل</h4>
                            <div class="bg-blue-50 p-3 rounded-lg">
                                <pre class="text-sm text-blue-800 whitespace-pre-wrap">{{ $patient->current_medications }}</pre>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Medical Conditions -->
                    @if($patient->medical_conditions)
                    <div class="mt-6">
                        <h4 class="font-semibold text-gray-900 mb-3">طبي شرایط</h4>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <pre class="text-sm text-yellow-800 whitespace-pre-wrap">{{ $patient->medical_conditions }}</pre>
                        </div>
                    </div>
                    @endif

                    <!-- Treatment Notes and Plan -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        @if($patient->treatment_notes)
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">د درملنې یادښتونه</h4>
                            <div class="bg-green-50 p-4 rounded-lg max-h-40 overflow-y-auto">
                                <p class="text-sm text-green-800">{{ $patient->treatment_notes }}</p>
                            </div>
                        </div>
                        @endif

                        @if($patient->treatment_plan)
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">د درملنې پلان</h4>
                            <div class="bg-purple-50 p-4 rounded-lg max-h-40 overflow-y-auto">
                                <p class="text-sm text-purple-800">{{ $patient->treatment_plan }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Dental Photos -->
                    @if($patient->dental_photos && count($patient->dental_photos) > 0)
                    <div class="mt-6">
                        <h4 class="font-semibold text-gray-900 mb-3">د ګاډو عکسونه ({{ count($patient->dental_photos) }})</h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($patient->dental_photos as $photo)
                            <div class="border border-gray-200 rounded-lg p-3 bg-gray-50 hover:bg-gray-100 transition">
                                <img src="{{ asset('storage/' . $photo['path']) }}"
                                     alt="{{ $photo['name'] }}"
                                     class="w-full h-20 object-cover rounded cursor-pointer"
                                     onclick="openImageModal('{{ asset('storage/' . $photo['path']) }}', '{{ $photo['name'] }}')">
                                <p class="text-xs text-gray-600 mt-2 truncate">{{ $photo['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($photo['uploaded_at'])->format('M j, Y') }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- X-Ray Records -->
                    @if($patient->xray_records && count($patient->xray_records) > 0)
                    <div class="mt-6">
                        <h4 class="font-semibold text-gray-900 mb-3">X-Ray ریکارډ ({{ count($patient->xray_records) }})</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($patient->xray_records as $record)
                            <div class="border border-gray-200 rounded-lg p-4 bg-gray-50 hover:bg-gray-100 transition">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">{{ $record['name'] }}</p>
                                        <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($record['uploaded_at'])->format('M j, Y') }}</p>
                                        <p class="text-xs text-gray-500">{{ number_format($record['size'] / 1024, 1) }} KB • {{ strtoupper($record['type']) }}</p>
                                    </div>
                                    <a href="{{ asset('storage/' . $record['path']) }}"
                                       target="_blank"
                                       class="text-clinic-600 hover:text-clinic-800 p-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Documents --}}
                @if($patient->documents && count($patient->documents) > 0)
                    <div class="bg-white shadow-lg rounded-lg p-6">
                        <h3 class="text-xl font-bold text-clinic-600 mb-4">د مریض اسناد ({{ count($patient->documents) }})</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($patient->documents as $doc)
                                <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="font-medium">{{ $doc['name'] }}</p>
                                            <p class="text-sm text-gray-600">{{ $doc['uploaded_at'] }}</p>
                                        </div>
                                        <a href="{{ asset('storage/' . $doc['path']) }}" target="_blank" class="text-clinic-600 hover:underline">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Appointments --}}
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-clinic-600">
                            اپواینټمنټونه ({{ $patient->appointments->count() }})
                        </h3>
                    </div>

                    @if($patient->appointments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-right">نیټه</th>
                                        <th class="px-4 py-2 text-right">وخت</th>
                                        <th class="px-4 py-2 text-right">ډاکټر</th>
                                        <th class="px-4 py-2 text-right">حالت</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach($patient->appointments as $appointment)
                                        <tr>
                                            <td class="px-4 py-2">{{ $appointment->appointment_date }}</td>
                                            <td class="px-4 py-2">{{ $appointment->appointment_time }}</td>
                                            <td class="px-4 py-2">{{ $appointment->doctor ? $appointment->doctor->name : 'نامعلوم' }}</td>
                                            <td class="px-4 py-2">
                                                <span class="px-3 py-1 rounded-full text-xs text-white
                                                    {{ $appointment->status == 'scheduled' ? 'bg-blue-500' : ($appointment->status == 'completed' ? 'bg-green-500' : 'bg-red-500') }}">
                                                    {{ ucfirst($appointment->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-8">هیڅ اپواینټمنټ نشته</p>
                    @endif
                </div>

                {{-- Treatments History --}}
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-clinic-600">
                            د ټریټمنټ تاریخچه ({{ $patient->treatments->count() }})
                        </h3>

                        <div class="flex gap-2">
                            @if($patient->treatments->count() > 0)
                                <a href="{{ route('treatments.timeline', $patient) }}"
                                   class="bg-clinic-600 text-white px-4 py-2 rounded hover:bg-clinic-700 transition text-sm">
                                    ټایم لائن
                                </a>
                                <a href="{{ route('treatments.export.pdf', $patient) }}" target="_blank"
                                   class="bg-clinic-600 text-white px-4 py-2 rounded hover:bg-clinic-700 transition text-sm">
                                    PDF چاپ
                                </a>
                            @endif
                            @if(auth()->user()->role == 'doctor' || auth()->user()->role == 'admin')
                                <a href="{{ route('treatments.create', $patient) }}"
                                   class="bg-clinic-600 text-white px-4 py-2 rounded hover:bg-clinic-700 transition text-sm">
                                    نوی ټریټمنټ
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($patient->treatments->count() > 0)
                        <div class="space-y-4">
                            @foreach($patient->treatments as $treatment)
                                <div class="border border-gray-200 rounded-lg p-5 bg-gray-50 hover:bg-gray-100 transition">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-3">
                                        <div>
                                            <strong>پروسیجر:</strong>
                                            {{ $treatment->treatmentType->name ?? 'نشته' }}
                                        </div>
                                        <div>
                                            <strong>نیټه:</strong>
                                            {{ $treatment->created_at->format('Y-m-d') }}
                                        </div>
                                        <div>
                                            <strong>درمل:</strong>
                                            {{ Str::limit($treatment->medications ?? 'نشته', 30) }}
                                        </div>
                                        <div>
                                            <strong>Follow-up:</strong>
                                            {{ $treatment->follow_up_date ?? 'نشته' }}
                                        </div>
                                    </div>

                                    @if($treatment->notes)
                                        <div class="mt-2">
                                            <strong>نوټس:</strong>
                                            <p class="text-sm text-gray-700 mt-1">{{ $treatment->notes }}</p>
                                        </div>
                                    @endif

                                    <div class="mt-4 text-left">
                                        <a href="{{ route('treatments.show', $treatment) }}"
                                           class="text-clinic-600 font-medium hover:underline">
                                            بشپړ تفصیل او عکسونه وګورئ →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-8">هیڅ ټریټمنټ ثبت شوی نه دی</p>
                    @endif
                </div>

                {{-- Prescriptions --}}
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-clinic-600">
                            نسخې ({{ $patient->prescriptions->count() }})
                        </h3>

                        <div class="flex gap-2">
                            @if($patient->prescriptions->count() > 0)
                                <a href="{{ route('patients.prescriptions.index', $patient) }}"
                                   class="bg-clinic-600 text-white px-4 py-2 rounded hover:bg-clinic-700 transition text-sm">
                                    ټول وګورئ
                                </a>
                            @endif
                            @if(auth()->user()->role == 'doctor' || auth()->user()->role == 'admin')
                                <a href="{{ route('patients.prescriptions.create', $patient) }}"
                                   class="bg-clinic-600 text-white px-4 py-2 rounded hover:bg-clinic-700 transition text-sm">
                                    نوی نسخه
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($patient->prescriptions->count() > 0)
                        <div class="space-y-4">
                            @foreach($patient->prescriptions->take(3) as $prescription)
                                <div class="border border-gray-200 rounded-lg p-5 bg-gray-50 hover:bg-gray-100 transition">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                                        <div>
                                            <strong>ډاکټر:</strong>
                                            {{ $prescription->doctor ? $prescription->doctor->name : 'نامعلوم' }}
                                        </div>
                                        <div>
                                            <strong>نیټه:</strong>
                                            {{ $prescription->prescription_date->format('Y-m-d') }}
                                        </div>
                                        <div>
                                            <strong>حالت:</strong>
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
                                        </div>
                                    </div>

                                    @if($prescription->medications)
                                        <div class="mt-2">
                                            <strong>درمل:</strong>
                                            <div class="text-sm text-gray-700 mt-1">
                                                @foreach($prescription->medications as $medicine)
                                                    {{ $medicine['name'] }} ({{ $medicine['dosage'] }}) -
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <div class="mt-4 text-left">
                                        <a href="{{ route('patients.prescriptions.show', [$patient, $prescription]) }}"
                                           class="text-clinic-600 font-medium hover:underline">
                                            بشپړ تفصیل وګورئ →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                            @if($patient->prescriptions->count() > 3)
                                <div class="text-center">
                                    <a href="{{ route('patients.prescriptions.index', $patient) }}"
                                       class="text-indigo-600 hover:underline">
                                        نور نسخې وګورئ ({{ $patient->prescriptions->count() - 3 }})
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-8">هیڅ نسخه ثبت شوی نه دی</p>
                    @endif
                </div>

                {{-- Health Messages --}}
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-clinic-600">
                            روغتیا پیغامونه ({{ $patient->healthMessages ? $patient->healthMessages->count() : 0 }})
                        </h3>

                        <div class="flex gap-2">
                            @if(auth()->user()->role == 'patient' && $patient->email === auth()->user()->email)
                                <a href="{{ route('patient-engagement.health-messages.create') }}"
                                   class="bg-clinic-600 text-white px-4 py-2 rounded hover:bg-clinic-700 transition text-sm">
                                    پیغام ولیږئ
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($patient->healthMessages && $patient->healthMessages->count() > 0)
                        <div class="space-y-4">
                            @foreach($patient->healthMessages->take(3) as $message)
                                <div class="border border-gray-200 rounded-lg p-5 bg-gray-50 hover:bg-gray-100 transition">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                                        <div>
                                            <strong>موضوع:</strong>
                                            {{ $message->subject }}
                                        </div>
                                        <div>
                                            <strong>ډول:</strong>
                                            {{ $message->message_type }}
                                        </div>
                                    </div>

                                    <div class="mt-2">
                                        <strong>پیغام:</strong>
                                        <p class="text-sm text-gray-700 mt-1">{{ Str::limit($message->message_content, 100) }}</p>
                                    </div>

                                    <div class="mt-4 text-left">
                                        <a href="{{ route('patient-engagement.health-messages.show', $message) }}"
                                           class="text-clinic-600 font-medium hover:underline">
                                            بشپړ پیغام وګورئ →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                            @if($patient->healthMessages->count() > 3)
                                <div class="text-center">
                                    <a href="{{ route('patient-engagement.health-messages.index') }}"
                                       class="text-indigo-600 hover:underline">
                                        نور پیغامونه وګورئ ({{ $patient->healthMessages->count() - 3 }})
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-8">هیڅ روغتیا پیغام نشته</p>
                    @endif
                </div>

                {{-- Patient Reviews --}}
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-clinic-600">
                            د مریض نظرونه ({{ $patient->reviews ? $patient->reviews->count() : 0 }})
                        </h3>

                        <div class="flex gap-2">
                            @if(auth()->user()->role == 'patient' && $patient->email === auth()->user()->email)
                                <a href="{{ route('patient-engagement.reviews.create') }}"
                                   class="bg-clinic-600 text-white px-4 py-2 rounded hover:bg-clinic-700 transition text-sm">
                                    نظر اضافه کړئ
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($patient->reviews && $patient->reviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($patient->reviews as $review)
                                <div class="border border-gray-200 rounded-lg p-5 bg-gray-50 hover:bg-gray-100 transition">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center">
                                            <span class="text-lg">{{ str_repeat('⭐', $review->rating) }}</span>
                                            <span class="ml-2 text-sm text-gray-600">({{ $review->rating }}/5)</span>
                                        </div>
                                        <span class="text-sm text-gray-500">{{ $review->created_at->format('M j, Y') }}</span>
                                    </div>

                                    <p class="text-gray-700">{{ $review->comment }}</p>

                                    @if($review->is_anonymous)
                                        <p class="text-xs text-gray-500 mt-2">انانیموس</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-center text-gray-500 py-8">هیڅ نظر نشته</p>
                    @endif
                </div>

                {{-- Financial Overview --}}
                <div class="bg-gradient-to-r from-clinic-600 to-clinic-800 text-white rounded-lg shadow-lg p-6 mb-6">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold mb-2">مالي خلاصه</h2>
                            <p class="text-clinic-100">د مریض ټول مالي ریکارډ</p>
                        </div>
                        <div class="text-right">
                            @php
                                $totalBilled = $patient->billings->sum('total');
                                $totalPaid = $patient->billings->where('status', 'paid')->sum('total');
                                $totalPending = $patient->billings->where('status', 'pending')->sum('total');
                            @endphp
                            <div class="text-3xl font-bold">{{ number_format($totalBilled, 2) }} AFN</div>
                            <div class="text-sm text-green-100">ټول بلینګ</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        <div class="bg-white bg-opacity-20 rounded-lg p-4">
                            <div class="text-2xl font-bold">{{ number_format($totalPaid, 2) }} AFN</div>
                            <div class="text-sm">پرداخت شوی</div>
                            <div class="w-full bg-white bg-opacity-30 rounded-full h-2 mt-2">
                                <div class="bg-green-400 h-2 rounded-full" style="width: {{ $totalBilled > 0 ? ($totalPaid / $totalBilled) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-lg p-4">
                            <div class="text-2xl font-bold">{{ number_format($totalPending, 2) }} AFN</div>
                            <div class="text-sm">پاتې</div>
                            <div class="w-full bg-white bg-opacity-30 rounded-full h-2 mt-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $totalBilled > 0 ? ($totalPending / $totalBilled) * 100 : 0 }}%"></div>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-20 rounded-lg p-4">
                            <div class="text-lg font-bold">{{ $patient->billings->count() }}</div>
                            <div class="text-sm">ټول بلینګونه</div>
                        </div>
                    </div>
                </div>

                {{-- Billings List --}}
                <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b flex justify-between items-center">
                        <h3 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            بلینګونه ({{ $patient->billings->count() }})
                        </h3>

                        <div class="flex gap-2">
                            @if($patient->billings->count() > 0)
                                <button onclick="window.print()" class="bg-clinic-600 text-white px-4 py-2 rounded-lg hover:bg-clinic-700 text-sm flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                    </svg>
                                    پرنټ
                                </button>
                            @endif
                            @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                                <a href="{{ route('billing.create', ['patient_id' => $patient->id]) }}" class="bg-clinic-600 text-white px-4 py-2 rounded-lg hover:bg-clinic-700 text-sm flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    نوی بلینګ
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($patient->billings->count() > 0)
                        <div class="divide-y divide-gray-200">
                            @foreach($patient->billings as $billing)
                                <div class="p-6 hover:bg-gray-50 transition">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3 mb-2">
                                                <h4 class="text-lg font-semibold text-gray-900">
                                                    بلینګ #{{ $billing->id }}
                                                </h4>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                                    {{ $billing->status == 'paid' ? 'bg-green-100 text-green-800' :
                                                       ($billing->status == 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                                       ($billing->status == 'overdue' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                                    {{ $billing->status == 'paid' ? 'پرداخت شوی' :
                                                       ($billing->status == 'pending' ? 'پاتې' :
                                                       ($billing->status == 'overdue' ? 'تېر مهاله' : $billing->status)) }}
                                                </span>
                                            </div>

                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                                                <div>
                                                    <span class="font-medium">نیټه:</span>
                                                    {{ $billing->created_at->format('l, F j, Y') }}
                                                </div>
                                                <div>
                                                    <span class="font-medium">پرداخت نیټه:</span>
                                                    {{ $billing->due_date ? $billing->due_date->format('M j, Y') : 'نشته' }}
                                                </div>
                                                <div>
                                                    <span class="font-medium">وخت:</span>
                                                    {{ $billing->created_at->diffForHumans() }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="text-left">
                                            <div class="text-2xl font-bold text-green-600">{{ number_format($billing->total, 2) }} AFN</div>
                                            <div class="text-sm text-gray-500">مجموعه</div>
                                        </div>
                                    </div>

                                    @if($billing->description)
                                        <div class="mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">تفصیل</h5>
                                            <p class="text-gray-700 bg-gray-50 p-3 rounded-lg">{{ $billing->description }}</p>
                                        </div>
                                    @endif

                                    <!-- Treatment Link -->
                                    @if($billing->treatment)
                                        <div class="mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">اړوند ټریټمنټ</h5>
                                            <div class="bg-blue-50 p-3 rounded-lg">
                                                <a href="{{ $billing->treatment ? route('treatments.show', $billing->treatment) : '#' }}" class="text-clinic-700 hover:text-clinic-800 font-medium">
                                                    {{ $billing->treatment ? ($billing->treatment->treatmentType ? $billing->treatment->treatmentType->name : 'نشته') : 'نشته' }} - {{ $billing->treatment ? $billing->treatment->procedure_type_label : 'نشته' }}
                                                </a>
                                                <p class="text-sm text-blue-600 mt-1">{{ $billing->treatment ? $billing->treatment->treatment_date->format('M j, Y') : 'نشته' }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Payments -->
                                    @if($billing->payments && $billing->payments->count() > 0)
                                        <div class="mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">پرداختونه</h5>
                                            <div class="space-y-2">
                                                @foreach($billing->payments as $payment)
                                                    <div class="flex justify-between items-center bg-green-50 p-3 rounded-lg">
                                                        <div>
                                                            <span class="font-medium text-green-800">{{ number_format($payment->amount, 2) }} AFN</span>
                                                            <span class="text-sm text-green-600 ml-2">{{ $payment->method }}</span>
                                                            <span class="text-sm text-gray-500">• {{ $payment->created_at->format('M j, Y') }}</span>
                                                        </div>
                                                        <span class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded">تایید شوی</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Actions -->
                                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200">
                                        <a href="{{ route('billing.show', $billing) }}" class="text-clinic-600 hover:text-clinic-800 text-sm font-medium flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            تفصیل
                                        </a>
                                        @if(in_array(auth()->user()->role, ['admin', 'receptionist']) && $billing->status !== 'paid')
                                            <a href="{{ route('billing.edit', $billing) }}" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                ایډیټ
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Summary Footer -->
                        <div class="bg-gray-50 px-6 py-4 border-t">
                            <div class="flex justify-between items-center text-sm">
                                <span class="font-medium text-gray-700">ټول بلینګونه: {{ $patient->billings->count() }}</span>
                                <div class="flex gap-6">
                                    <span class="text-green-600 font-medium">
                                        پرداخت شوی: {{ number_format($totalPaid, 2) }} AFN
                                    </span>
                                    <span class="text-yellow-600 font-medium">
                                        پاتې: {{ number_format($totalPending, 2) }} AFN
                                    </span>
                                    <span class="text-gray-900 font-bold">
                                        مجموع: {{ number_format($totalBilled, 2) }} AFN
                                    </span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">هیڅ بلینګ نشته</h3>
                            <p class="text-gray-500 mb-6">د مریض لپاره تر اوسه پورې بلینګ نه دی جوړ شوی</p>
                            @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                                <a href="{{ route('billing.create', ['patient_id' => $patient->id]) }}" class="bg-clinic-600 text-white px-6 py-3 rounded-lg hover:bg-clinic-700 inline-flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    لومړی بلینګ جوړ کړئ
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 hidden z-50 flex items-center justify-center p-4">
        <div class="relative max-w-4xl max-h-full">
            <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain">
            <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white bg-black bg-opacity-50 rounded-full p-2 hover:bg-opacity-75">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <div id="modalCaption" class="absolute bottom-4 left-4 right-4 text-white bg-black bg-opacity-50 p-2 rounded"></div>
        </div>
    </div>

    <script>
        function openImageModal(src, caption) {
            document.getElementById('modalImage').src = src;
            document.getElementById('modalCaption').textContent = caption;
            document.getElementById('imageModal').classList.remove('hidden');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImageModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !document.getElementById('imageModal').classList.contains('hidden')) {
                closeImageModal();
            }
        });
    </script>
@endsection