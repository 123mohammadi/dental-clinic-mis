@extends('layouts.app')

@section('title', 'روزنه تفصیلات')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="{{ route('trainings.index') }}"
                       class="text-clinic-600 hover:text-clinic-900 transition-colors duration-150">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $training->title }}</h1>
                        <p class="mt-2 text-gray-600">د روزنې ریکارډ #{{ $training->id }}</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('trainings.edit', $training) }}"
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        سمول
                    </a>
                    <button type="button"
                            onclick="openDeleteModal({{ $training->id }})"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        لیرې کول
                    </button>
                </div>
            </div>
        </div>

        <!-- Training Details -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-500">سرلیک</label>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $training->title }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">ښوونکی</label>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $training->instructor }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">ځای</label>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $training->location }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">لګښت</label>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $training->cost ? number_format($training->cost, 2) . ' افغانی' : '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">د پیل نېټه</label>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $training->start_date->format('Y-m-d') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-500">د پای نېټه</label>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $training->end_date->format('Y-m-d') }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">برخوال شوي</label>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $training->participants ?: '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">سرټیفکیټونه</label>
                    <p class="mt-1 text-lg font-medium text-gray-900">{{ $training->certificates ?: '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">تفصیل</label>
                    <p class="mt-1 text-gray-900">{{ $training->description }}</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-500">یادښتونه</label>
                    <p class="mt-1 text-gray-900">{{ $training->notes ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<x-modal name="delete-training-modal" :show="false" maxWidth="md">
    <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">آیا ډاډه یاست؟</h2>
        <p class="mt-2 text-sm text-gray-600">تاسو د دې روزنې د لیرې کولو په حال کې یاست. دا عمل نه شي بېرته راګرځیدلی.</p>
        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="window.dispatchEvent(new CustomEvent('close-modal', { detail: 'delete-training-modal' }))" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                لغوه
            </button>
            <form method="POST" action="{{ route('trainings.destroy', $training) }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                    هو، لیرې کړئ
                </button>
            </form>
        </div>
    </div>
</x-modal>

<script>
function openDeleteModal(id) {
    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'delete-training-modal' }));
}
</script>

@endsection