@extends('layouts.app')

@section('title', 'د شکایت تفصیلات')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">د شکایت تفصیلات</h1>
                <p class="mt-2 text-gray-600">شکایت ID: {{ $complaint->id }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('complaints.edit', $complaint) }}"
                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    سمول
                </a>
                <a href="{{ route('complaints.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بیرته
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Complaint Details -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    د شکایت معلومات
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">د ناروغ نوم</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->patient ? $complaint->patient->name : 'نشته' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">د ناروغ ID</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->patient ? $complaint->patient->patient_id : 'نشته' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">د شکایت نیټه</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->complaint_date->format('Y-m-d') }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">د شکایت ډول</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->complaint_type_label }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">د اخیستونکي نوم</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->reported_by }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">حالت</label>
                        <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium {{ $complaint->status_color }}-100 text-{{ $complaint->status_color }}-800">
                            {{ $complaint->status_label }}
                        </span>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">تفصیل</label>
                    <div class="bg-gray-50 px-4 py-3 rounded-lg">
                        <p class="text-gray-900 whitespace-pre-wrap">{{ $complaint->description }}</p>
                    </div>
                </div>

                @if($complaint->resolution)
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">د حل تفصیل</label>
                    <div class="bg-green-50 px-4 py-3 rounded-lg border-l-4 border-green-400">
                        <p class="text-gray-900 whitespace-pre-wrap">{{ $complaint->resolution }}</p>
                    </div>
                </div>
                @endif

                @if($complaint->notes)
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Follow-up یادښتونه</label>
                    <div class="bg-blue-50 px-4 py-3 rounded-lg border-l-4 border-blue-400">
                        <p class="text-gray-900 whitespace-pre-wrap">{{ $complaint->notes }}</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Resolution Details -->
            @if($complaint->status == 'resolved' || $complaint->status == 'closed')
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    د حل معلومات
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($complaint->resolution_date)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">د حل نیټه</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->resolution_date->format('Y-m-d') }}
                        </p>
                    </div>
                    @endif

                    @if($complaint->resolved_by)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">حل کړونکی</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->resolved_by }}
                        </p>
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">د حل وخت</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->complaint_date->diffInDays($complaint->resolution_date ?? now()) }} ورځې
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">حالت</label>
                        <span class="inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium {{ $complaint->status_color }}-100 text-{{ $complaint->status_color }}-800">
                            {{ $complaint->status_label }}
                        </span>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">حالت</h3>
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full {{ $complaint->status_color }}-100 mb-4">
                        @if($complaint->status == 'open')
                            <svg class="w-8 h-8 text-{{ $complaint->status_color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        @elseif($complaint->status == 'investigating')
                            <svg class="w-8 h-8 text-{{ $complaint->status_color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        @elseif($complaint->status == 'resolved')
                            <svg class="w-8 h-8 text-{{ $complaint->status_color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @else
                            <svg class="w-8 h-8 text-{{ $complaint->status_color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @endif
                    </div>
                    <h4 class="text-xl font-semibold text-gray-900">{{ $complaint->status_label }}</h4>
                    <p class="text-sm text-gray-600 mt-2">
                        {{ $complaint->complaint_date->diffForHumans() }}
                    </p>
                </div>
            </div>

            <!-- Priority & Timeline -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">اولويت او مهاله</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">اولويت</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $complaint->priority_color }}-100 text-{{ $complaint->priority_color }}-800">
                            {{ $complaint->priority_label }}
                        </span>
                    </div>

                    @if($complaint->follow_up_date)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Follow-up نیټه</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->follow_up_date->format('Y-m-d') }}
                        </p>
                        @if($complaint->is_overdue)
                            <p class="text-red-600 text-sm mt-1">تېر مهاله!</p>
                        @endif
                    </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">د خلاصیدو ورځې</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded-lg">
                            {{ $complaint->days_open }} ورځې
                        </p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">عملیات</h3>

                <div class="space-y-3">
                    <a href="{{ route('complaints.edit', $complaint) }}"
                       class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-3 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        سمول
                    </a>

                    <form method="POST" action="{{ route('complaints.destroy', $complaint) }}"
                          onsubmit="return confirm('آیا ډاډه یاست چې غواړئ دا شکایت لیرې کړئ؟')"
                          class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-3 rounded-lg transition-colors duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            لیرې کول
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection