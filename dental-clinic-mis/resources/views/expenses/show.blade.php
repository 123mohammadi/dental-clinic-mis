@extends('layouts.app')

@section('title', 'د مصرف تفصیلات')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-red-600 text-white px-6 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold">د مصرف تفصیلات</h1>
                    <p class="text-red-100">مصرف ID: {{ $expense->id }}</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('expenses.edit', $expense) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        سمول
                    </a>
                    <a href="{{ route('expenses.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        بیرته
                    </a>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">بنسټیز معلومات</h3>

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">نیټه</label>
                            <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded">{{ $expense->date->format('Y/m/d') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">کټګوري</label>
                            <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded">{{ $expense->category_label }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">اندازه</label>
                            <p class="mt-1 text-lg font-bold text-red-600 bg-gray-50 px-3 py-2 rounded">{{ number_format($expense->amount, 2) }} افغانی</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">د تادیې میتود</label>
                            <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded">{{ $expense->payment_method_label }}</p>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">نور معلومات</h3>

                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">د تادیې وصول کوونکی</label>
                            <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded">{{ $expense->paid_to }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">د بل/رسید شمېره</label>
                            <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded">{{ $expense->bill_number ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">د منظور کوونکي نوم</label>
                            <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded">{{ $expense->approved_by ?? '-' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">حالت</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($expense->status == 'paid') bg-green-100 text-green-800 @else bg-yellow-100 text-yellow-800 @endif">
                                {{ $expense->status_label }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mt-6">
                <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">تفصیل/بیان</h3>
                <div class="mt-4 bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-900 whitespace-pre-wrap">{{ $expense->description }}</p>
                </div>
            </div>

            <!-- Notes -->
            @if($expense->notes)
            <div class="mt-6">
                <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">یادښتونه</h3>
                <div class="mt-4 bg-yellow-50 p-4 rounded-lg">
                    <p class="text-yellow-900 whitespace-pre-wrap">{{ $expense->notes }}</p>
                </div>
            </div>
            @endif

            <!-- Documents -->
            @if($expense->documents && count($expense->documents_array) > 0)
            <div class="mt-6">
                <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">اسناد</h3>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($expense->documents_array as $document)
                        <a href="{{ Storage::url($document['path']) }}" target="_blank"
                           class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                            <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-medium text-blue-900">{{ $document['name'] }}</p>
                                <p class="text-xs text-blue-600">{{ \Carbon\Carbon::parse($document['uploaded_at'])->format('Y/m/d H:i') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Timestamps -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 border-b pb-2">د ثبت معلومات</h3>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">د ثبت نیټه</label>
                        <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded">{{ $expense->created_at->format('Y/m/d H:i') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">وروستی تازه</label>
                        <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded">{{ $expense->updated_at->format('Y/m/d H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Footer -->
        <div class="bg-gray-50 px-6 py-4 border-t">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-500">
                    ثبت شوی له {{ $expense->created_at->diffForHumans() }}
                </div>
                <div class="flex gap-3">
                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="inline"
                          onsubmit="return confirm('آیا مطمئن هستید چې دا مصرف ړنګ کړئ؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            ړنګول
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection