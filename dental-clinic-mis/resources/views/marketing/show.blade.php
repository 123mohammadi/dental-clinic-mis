@extends('layouts.app')

@section('title', 'د مارکیټینګ کمپاین تفصیلات')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $campaign->name }}</h1>
                <p class="mt-2 text-gray-600">{{ $campaign->description }}</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('marketing-campaigns.edit', $campaign) }}"
                   class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    سمول
                </a>
                <a href="{{ route('marketing-campaigns.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بیرته
                </a>
            </div>
        </div>
    </div>

    <!-- Campaign Status -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="text-2xl font-bold text-gray-900">کمپاین #{{ $campaign->id }}</div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($campaign->status == 'active') bg-green-100 text-green-800
                    @elseif($campaign->status == 'upcoming') bg-blue-100 text-blue-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ $campaign->status_label }}
                </span>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-500">د جوړولو نیټه</div>
                <div class="font-medium">{{ $campaign->created_at->format('M j, Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Campaign Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Basic Information -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">بنسټیز معلومات</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">کمپاین نوم</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $campaign->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">ډول</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $campaign->type_label }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">د پیل نیټه</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $campaign->start_date->format('M j, Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">د پای نیټه</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $campaign->end_date ? $campaign->end_date->format('M j, Y') : 'نشته' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">بودجه</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $campaign->budget_formatted }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">لګښت</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $campaign->actual_cost_formatted }}</p>
                    </div>
                </div>
                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700">تفصیل</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $campaign->description }}</p>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">کارکردګي شاخصونه</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ number_format($campaign->target_audience ?? 0) }}</div>
                        <div class="text-sm text-gray-500">هدفمند خلک</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ number_format($campaign->reach ?? 0) }}</div>
                        <div class="text-sm text-gray-500">رسیدنې</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ number_format($campaign->responses ?? 0) }}</div>
                        <div class="text-sm text-gray-500">ځوابونه</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-orange-600">{{ number_format($campaign->conversions ?? 0) }}</div>
                        <div class="text-sm text-gray-500">تبدیلی</div>
                    </div>
                </div>

                @if($campaign->reach && $campaign->responses)
                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">د ځوابونو نرخ</label>
                        <p class="mt-1 text-lg font-semibold text-purple-600">{{ $campaign->response_rate }}%</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">د تبدیلو نرخ</label>
                        <p class="mt-1 text-lg font-semibold text-orange-600">{{ $campaign->conversion_rate }}%</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Results -->
            @if($campaign->results)
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">پایلې</h3>
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $campaign->results }}</p>
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($campaign->notes)
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">یادښتونه</h3>
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $campaign->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Campaign Progress -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">کمپاین پرمختګ</h3>
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span>وخت</span>
                            <span>{{ $campaign->duration }} ورځې</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>

                    @if($campaign->budget && $campaign->actual_cost)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span>بودجه مصرف</span>
                            <span>{{ $campaign->budget_utilization }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ min($campaign->budget_utilization, 100) }}%"></div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">چټک احصایې</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">کمپاین حالت:</span>
                        <span class="text-sm font-medium {{ $campaign->status == 'active' ? 'text-green-600' : ($campaign->status == 'upcoming' ? 'text-blue-600' : 'text-gray-600') }}">
                            {{ $campaign->status_label }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">د پیل نیټه:</span>
                        <span class="text-sm font-medium">{{ $campaign->start_date->format('M j, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">د پای نیټه:</span>
                        <span class="text-sm font-medium">{{ $campaign->end_date ? $campaign->end_date->format('M j, Y') : 'نشته' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">بودجه:</span>
                        <span class="text-sm font-medium">{{ $campaign->budget_formatted }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">لګښت:</span>
                        <span class="text-sm font-medium">{{ $campaign->actual_cost_formatted }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-4">عملیات</h3>
                <div class="space-y-3">
                    <a href="{{ route('marketing-campaigns.edit', $campaign) }}"
                       class="w-full bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        کمپاین سمول
                    </a>
                    <button type="button"
                            onclick="openDeleteModal({{ $campaign->id }})"
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        کمپاین لیرې کول
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<x-modal name="delete-campaign-modal" :show="false" maxWidth="md">
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">آیا ډاډه یاست؟</h2>
        <p class="mt-2 text-sm text-gray-600">تاسو د دې کمپاین لیرې کولو په حال کې یاست. دا عمل نه شي بېرته راګرځیدلی.</p>
        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'delete-campaign-modal' }))" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                لغوه
            </button>
            <form id="delete-campaign-form" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    هو، لیرې کړئ
                </button>
            </form>
        </div>
    </div>
</x-modal>

<script>
function openDeleteModal(id) {
    document.getElementById('delete-campaign-form').action = '/marketing-campaigns/' + id;
    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-campaign-modal' }));
}
</script>

@endsection