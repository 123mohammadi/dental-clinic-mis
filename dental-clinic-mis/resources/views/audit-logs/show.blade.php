@extends('layouts.app')

@section('title', __('Audit Log Details'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">د فعالیت تفصیلات</h1>
                    <p class="mt-2 text-gray-600">د فعالیت بشپړ معلومات</p>
                </div>
                <a href="{{ route('audit-logs.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بیرته
                </a>
            </div>
        </div>

        <!-- Audit Log Details -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">معلومات</h3>
            </div>

            <div class="p-6 space-y-6">
                <!-- Basic Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">کاروونکی</label>
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                    <span class="text-sm font-medium text-gray-700">
                                        {{ substr($auditLog->user->name ?? 'N/A', 0, 1) }}
                                    </span>
                                </div>
                            </div>
                            <div class="mr-3">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $auditLog->user->name ?? 'N/A' }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $auditLog->user->email ?? '' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">عمل</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($auditLog->action === 'created') bg-green-100 text-green-800
                            @elseif($auditLog->action === 'updated') bg-blue-100 text-blue-800
                            @elseif($auditLog->action === 'deleted' || $auditLog->action === 'soft_deleted') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            @if($auditLog->action === 'created')
                                اضافه شو
                            @elseif($auditLog->action === 'updated')
                                تازه شو
                            @elseif($auditLog->action === 'deleted' || $auditLog->action === 'soft_deleted')
                                حذف شو
                            @else
                                {{ ucfirst($auditLog->action) }}
                            @endif
                        </span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">ماډیول</label>
                        <div class="text-sm text-gray-900">
                            {{ $auditLog->model_type }}
                            @if($auditLog->model_id)
                                <span class="text-gray-500">(ID: {{ $auditLog->model_id }})</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">IP پته</label>
                        <div class="text-sm text-gray-900">
                            {{ $auditLog->ip_address ?? 'N/A' }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">نیټه او وخت</label>
                        <div class="text-sm text-gray-900">
                            {{ $auditLog->created_at->format('l, F j, Y \a\t g:i A') }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">User Agent</label>
                        <div class="text-sm text-gray-900 break-all">
                            {{ $auditLog->user_agent ?? 'N/A' }}
                        </div>
                    </div>
                </div>

                <!-- Old Values -->
                @if($auditLog->old_values && count($auditLog->old_values) > 0)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">پخواني ارزښتونه</label>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <pre class="text-sm text-red-800 whitespace-pre-wrap">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                @endif

                <!-- New Values -->
                @if($auditLog->new_values && count($auditLog->new_values) > 0)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">نوي ارزښتونه</label>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <pre class="text-sm text-green-800 whitespace-pre-wrap">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                @endif

                <!-- Changes Summary -->
                @if($auditLog->old_values && $auditLog->new_values)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">بدلونونه</label>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="space-y-2">
                                @foreach($auditLog->new_values as $key => $newValue)
                                    @php
                                        $oldValue = $auditLog->old_values[$key] ?? null;
                                        $hasChanged = $oldValue !== $newValue;
                                    @endphp
                                    @if($hasChanged)
                                        <div class="flex items-start space-x-2">
                                            <span class="text-blue-600 font-medium">{{ $key }}:</span>
                                            <div class="flex-1">
                                                <span class="text-red-600 line-through">{{ is_array($oldValue) ? json_encode($oldValue) : $oldValue }}</span>
                                                <span class="text-green-600 mx-2">→</span>
                                                <span class="text-green-600">{{ is_array($newValue) ? json_encode($newValue) : $newValue }}</span>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection