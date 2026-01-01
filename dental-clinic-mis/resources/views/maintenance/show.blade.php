@extends('layouts.app')

@section('title', 'د ساتنې ریکارډ لیدل')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">د ساتنې ریکارډ</h1>
                    <p class="mt-2 text-gray-600">د سامان ساتنې ریکارډ تفصیلات</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('maintenance.edit', $maintenance) }}"
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        سمول
                    </a>
                    <a href="{{ route('maintenance.index') }}"
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        بیرته
                    </a>
                </div>
            </div>
        </div>

        <!-- Maintenance Details -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">تفصیلات</h2>
            </div>

            <div class="px-8 py-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Equipment -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">سامان</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="{{ route('equipment.show', $maintenance->equipment) }}"
                               class="text-clinic-600 hover:text-clinic-900 font-medium">
                                {{ $maintenance->equipment->name }}
                            </a>
                            <div class="text-gray-500">{{ $maintenance->equipment->model }}</div>
                        </dd>
                    </div>

                    <!-- Maintenance Date -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د ساتنې نېټه</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->maintenance_date->format('M j, Y') }}</dd>
                    </div>

                    <!-- Maintenance Type -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د ساتنې ډول</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($maintenance->maintenance_type == 'routine') bg-green-100 text-green-800
                                @elseif($maintenance->maintenance_type == 'repair') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $maintenance->maintenance_type_label }}
                            </span>
                        </dd>
                    </div>

                    <!-- Cost -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">لګښت</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->cost_formatted }}</dd>
                    </div>

                    <!-- Technician Name -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د تخنیکر نوم</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->technician_name ?? '-' }}</dd>
                    </div>

                    <!-- Company Name -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د شرکت نوم</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->company_name ?? '-' }}</dd>
                    </div>

                    <!-- Next Maintenance Date -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د بل ساتنې نېټه</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($maintenance->next_maintenance_date)
                                {{ $maintenance->next_maintenance_date->format('M j, Y') }}
                            @else
                                -
                            @endif
                        </dd>
                    </div>

                    <!-- Created At -->
                    <div>
                        <dt class="text-sm font-medium text-gray-500">د ثبت نېټه</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $maintenance->created_at->format('M j, Y H:i') }}</dd>
                    </div>
                </dl>

                <!-- Problem Description -->
                @if($maintenance->problem_description)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500 mb-2">ستونزه/تفصیل</dt>
                    <dd class="text-sm text-gray-900 bg-gray-50 rounded-lg p-4">{{ $maintenance->problem_description }}</dd>
                </div>
                @endif

                <!-- Work Done -->
                @if($maintenance->work_done)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500 mb-2">د کار تفصیل</dt>
                    <dd class="text-sm text-gray-900 bg-gray-50 rounded-lg p-4">{{ $maintenance->work_done }}</dd>
                </div>
                @endif

                <!-- Parts Used -->
                @if($maintenance->parts_used)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500 mb-2">استعمال شوي پرزې</dt>
                    <dd class="text-sm text-gray-900 bg-gray-50 rounded-lg p-4">{{ $maintenance->parts_used }}</dd>
                </div>
                @endif

                <!-- Notes -->
                @if($maintenance->notes)
                <div class="mt-6">
                    <dt class="text-sm font-medium text-gray-500 mb-2">یادښتونه</dt>
                    <dd class="text-sm text-gray-900 bg-gray-50 rounded-lg p-4">{{ $maintenance->notes }}</dd>
                </div>
                @endif
            </div>
        </div>

        <!-- Delete Section -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">د ریکارډ ړنګول</h3>
                    <p class="mt-1 text-sm text-gray-600">دا عمل نه شي بېرته راګرځیدلی.</p>
                </div>
                <button type="button"
                        data-id="{{ $maintenance->id }}"
                        onclick="openDeleteModal(this.dataset.id)"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    ړنګول
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<x-modal name="delete-maintenance-modal" :show="false" maxWidth="md">
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">آیا ډاډه یاست؟</h2>
        <p class="mt-2 text-sm text-gray-600">تاسو د دې ساتنې ریکارډ ړنګولو په حال کې یاست. دا عمل نه شي بېرته راګرځیدلی.</p>
        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'delete-maintenance-modal' }))" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                لغوه
            </button>
            <form id="delete-maintenance-form" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    هو، ړنګ کړه
                </button>
            </form>
        </div>
    </div>
</x-modal>

<script>
function openDeleteModal(id) {
    document.getElementById('delete-maintenance-form').action = '/maintenance/' + id;
    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-maintenance-modal' }));
}
</script>

@endsection