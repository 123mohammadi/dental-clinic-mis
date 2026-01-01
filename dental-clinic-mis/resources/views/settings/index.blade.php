@extends('layouts.app')

@section('title', __('settings.settings'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">د کلینیک تنظیمات</h1>
            <p class="mt-2 text-gray-600">د کلینیک مختلف برخو تنظیمات مدیریت کړئ</p>
        </div>

        <!-- Settings Tabs -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100">
            <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <!-- Tab Navigation -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <nav class="flex flex-wrap">
                    <button type="button" class="tab-button active px-6 py-5 text-sm font-semibold text-blue-600 border-b-3 border-blue-600 bg-white flex items-center space-x-2 min-w-max transition-all duration-200 hover:bg-blue-50" data-tab="general">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>عمومی تنظیمات</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="billing">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                        <span>مالی تنظیمات</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="inventory">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span>انبار تنظیمات</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="notifications">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM15 17H9a6 6 0 01-6-6V9a6 6 0 016-6h6m0 0v6m0-6H9m6 0h6"/>
                        </svg>
                        <span>خبرتیاوې</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="patients">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>ناروغان تنظیمات</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="treatments">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                        <span>درملنه تنظیمات</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="doctor-salary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>د ډاکټرانو معاش</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="security">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>امنیت تنظیمات</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="integrations">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <span>ادغامونه</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="user-accounts">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                        <span>کاروونکي حسابونه</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="receipt-format">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>د رسید فارمټ</span>
                    </button>
                    <button type="button" class="tab-button px-6 py-5 text-sm font-medium text-gray-600 border-b-3 border-transparent bg-gray-50 hover:bg-white hover:text-gray-900 flex items-center space-x-2 min-w-max transition-all duration-200" data-tab="discount-policy">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span>د تخفیف پالیسي</span>
                    </button>
                </nav>
            </div>

                <!-- General Settings Tab -->
                <div id="general-tab" class="tab-content p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">عمومی تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <!-- Clinic Information Section -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label for="clinic_name" class="block text-sm font-medium text-gray-700 mb-2">
                                د کلینیک نوم
                            </label>
                            <input type="text" id="clinic_name" name="clinic_name" value="{{ old('clinic_name', $clinicName) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent"
                                   required>
                            @error('clinic_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="clinic_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                د کلینیک تلیفون
                            </label>
                            <input type="text" id="clinic_phone" name="clinic_phone" value="{{ old('clinic_phone', $clinicPhone) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('clinic_phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="clinic_email" class="block text-sm font-medium text-gray-700 mb-2">
                                د کلینیک ایمیل
                            </label>
                            <input type="email" id="clinic_email" name="clinic_email" value="{{ old('clinic_email', $clinicEmail) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('clinic_email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="clinic_website" class="block text-sm font-medium text-gray-700 mb-2">
                                ویبسایټ
                            </label>
                            <input type="url" id="clinic_website" name="clinic_website" value="{{ old('clinic_website', $clinicWebsite) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('clinic_website')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                        <!-- Clinic Logo & Address -->
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label for="clinic_logo" class="block text-sm font-semibold text-gray-700 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    د کلینیک لوګو
                                </label>
                                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300 hover:border-blue-400 transition-colors">
                                    <div class="flex-shrink-0">
                                        <img src="{{ $clinicLogo }}?v={{ time() }}" alt="Current Logo" class="w-16 h-16 rounded-lg object-cover border-2 border-white shadow-sm">
                                    </div>
                                    <div class="flex-1">
                                        <input type="file" id="clinic_logo" name="clinic_logo" accept=".jpg,.jpeg,.png,.gif" onchange="this.form.submit()"
                                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-colors">
                                        <p class="mt-1 text-xs text-gray-500">JPG, PNG, GIF. حداکثر اندازه: 2MB</p>
                                    </div>
                                </div>
                                @error('clinic_logo')
                                    <p class="mt-1 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                                @if(isset($logoWarning) && $logoWarning)
                                    <div class="mt-2 p-3 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded-lg flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $logoWarning }}
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-2">
                                <label for="clinic_address" class="block text-sm font-semibold text-gray-700 flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    د کلینیک پته
                                </label>
                                <textarea id="clinic_address" name="clinic_address" rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 shadow-sm resize-none"
                                          placeholder="د کلینیک بشپړ پته ولېکئ...">{{ old('clinic_address', $clinicAddress) }}</textarea>
                                @error('clinic_address')
                                    <p class="mt-1 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact & System Settings -->
                    <div class="bg-gradient-to-r from-red-50 to-orange-50 rounded-xl p-6 border border-red-100">
                        <h4 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            د بیړني حالت معلومات او سیسټم تنظیمات
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-2">
                                <label for="emergency_phone" class="block text-sm font-semibold text-gray-700">
                                    د بیړني حالت تلیفون
                                </label>
                                <input type="text" id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone', $emergencyPhone) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 shadow-sm"
                                       placeholder="+93701234567">
                                @error('emergency_phone')
                                    <p class="mt-1 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="emergency_contact" class="block text-sm font-semibold text-gray-700">
                                    د بیړني حالت اړیکه
                                </label>
                                <input type="text" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact', $emergencyContact) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 shadow-sm"
                                       placeholder="د اړیکې نوم">
                                @error('emergency_contact')
                                    <p class="mt-1 text-sm text-red-600 flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        @if(Auth::user()->role === 'admin')
                        <!-- System Settings -->
                        <div class="border-t pt-6">
                            <h5 class="text-sm font-semibold text-gray-900 mb-4">سیسټم تنظیمات</h5>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="space-y-2">
                                    <label for="currency" class="block text-sm font-semibold text-gray-700">
                                        اسعارو
                                    </label>
                                    <select id="currency" name="currency"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 shadow-sm bg-white">
                                        <option value="AFN" {{ $currency == 'AFN' ? 'selected' : '' }}>🇦🇫 افغانۍ (AFN)</option>
                                        <option value="USD" {{ $currency == 'USD' ? 'selected' : '' }}>🇺🇸 ډالر (USD)</option>
                                        <option value="EUR" {{ $currency == 'EUR' ? 'selected' : '' }}>🇪🇺 یورو (EUR)</option>
                                    </select>
                                    @error('currency')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label for="timezone" class="block text-sm font-semibold text-gray-700">
                                        وخت زون
                                    </label>
                                    <select id="timezone" name="timezone"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 shadow-sm bg-white">
                                        <option value="Asia/Kabul" {{ $timezone == 'Asia/Kabul' ? 'selected' : '' }}>🇦🇫 Asia/Kabul</option>
                                        <option value="UTC" {{ $timezone == 'UTC' ? 'selected' : '' }}>🌍 UTC</option>
                                    </select>
                                    @error('timezone')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label for="language" class="block text-sm font-semibold text-gray-700">
                                        ژبه
                                    </label>
                                    <select id="language" name="language"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 shadow-sm bg-white">
                                        <option value="ps" {{ $language == 'ps' ? 'selected' : '' }}>🇦🇫 پښتو</option>
                                        <option value="en" {{ $language == 'en' ? 'selected' : '' }}>🇺🇸 English</option>
                                        <option value="fa" {{ $language == 'fa' ? 'selected' : '' }}>🇮🇷 فارسی</option>
                                    </select>
                                    @error('language')
                                        <p class="mt-1 text-sm text-red-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Theme Selection -->
                    <div class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-100">
                        <h4 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z"/>
                            </svg>
                            د تھیم انتخاب
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="relative">
                                <input type="radio" name="theme" value="light" {{ $theme == 'light' ? 'checked' : '' }} class="sr-only peer">
                                <div class="p-4 border-2 border-gray-200 rounded-lg cursor-pointer peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-gray-300 transition-colors">
                                    <div class="w-full h-16 bg-white border border-gray-200 rounded mb-2 flex items-center justify-center">
                                        <span class="text-2xl">☀️</span>
                                    </div>
                                    <div class="text-center text-sm font-medium">روښانه</div>
                                </div>
                            </label>
                            <label class="relative">
                                <input type="radio" name="theme" value="dark" {{ $theme == 'dark' ? 'checked' : '' }} class="sr-only peer">
                                <div class="p-4 border-2 border-gray-200 rounded-lg cursor-pointer peer-checked:border-gray-800 peer-checked:bg-gray-100 hover:border-gray-300 transition-colors">
                                    <div class="w-full h-16 bg-gray-900 border border-gray-700 rounded mb-2 flex items-center justify-center">
                                        <span class="text-2xl">🌙</span>
                                    </div>
                                    <div class="text-center text-sm font-medium">تیاره</div>
                                </div>
                            </label>
                            <label class="relative">
                                <input type="radio" name="theme" value="color" {{ $theme == 'color' ? 'checked' : '' }} class="sr-only peer">
                                <div class="p-4 border-2 border-gray-200 rounded-lg cursor-pointer peer-checked:border-purple-500 peer-checked:bg-purple-50 hover:border-gray-300 transition-colors">
                                    <div class="w-full h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded mb-2 flex items-center justify-center">
                                        <span class="text-2xl">🎨</span>
                                    </div>
                                    <div class="text-center text-sm font-medium">رنګینه</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Billing Settings Tab -->
                <div id="billing-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">مالی تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tax_rate" class="block text-sm font-medium text-gray-700 mb-2">
                                د مالیې نرخ (%)
                            </label>
                            <input type="number" id="tax_rate" name="tax_rate" value="{{ old('tax_rate', $taxRate) }}" step="0.01" min="0" max="100"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('tax_rate')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="default_payment_terms" class="block text-sm font-medium text-gray-700 mb-2">
                                ډیفالټ د تادیې موده (ورځې)
                            </label>
                            <input type="number" id="default_payment_terms" name="default_payment_terms" value="{{ old('default_payment_terms', $defaultPaymentTerms) }}" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('default_payment_terms')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="invoice_prefix" class="block text-sm font-medium text-gray-700 mb-2">
                                د انوایس پریفیکس
                            </label>
                            <input type="text" id="invoice_prefix" name="invoice_prefix" value="{{ old('invoice_prefix', $invoicePrefix) }}" maxlength="10"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('invoice_prefix')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="default_payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                                ډیفالټ د تادیې میتود
                            </label>
                            <select id="default_payment_method" name="default_payment_method"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                <option value="cash" {{ $defaultPaymentMethod == 'cash' ? 'selected' : '' }}>نغدي</option>
                                <option value="card" {{ $defaultPaymentMethod == 'card' ? 'selected' : '' }}>کارډ</option>
                                <option value="bank_transfer" {{ $defaultPaymentMethod == 'bank_transfer' ? 'selected' : '' }}>بانکي انتقال</option>
                                <option value="insurance" {{ $defaultPaymentMethod == 'insurance' ? 'selected' : '' }}>بیمه</option>
                            </select>
                            @error('default_payment_method')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Inventory Settings Tab -->
                <div id="inventory-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">انبار تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="low_stock_threshold" class="block text-sm font-medium text-gray-700 mb-2">
                                د کمې زېرمې حد
                            </label>
                            <input type="number" id="low_stock_threshold" name="low_stock_threshold" value="{{ old('low_stock_threshold', $lowStockThreshold) }}" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('low_stock_threshold')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="expiration_alert_days" class="block text-sm font-medium text-gray-700 mb-2">
                                د ختمېدو خبرتیا (ورځې)
                            </label>
                            <input type="number" id="expiration_alert_days" name="expiration_alert_days" value="{{ old('expiration_alert_days', $expirationAlertDays) }}" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('expiration_alert_days')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="auto_reorder_enabled" name="auto_reorder_enabled" value="1" {{ old('auto_reorder_enabled', $autoReorderEnabled) ? 'checked' : '' }}
                                   class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                            <label for="auto_reorder_enabled" class="ml-2 block text-sm text-gray-900">
                                اتوماتیک ری ارډر فعال کړئ
                            </label>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Notifications Settings Tab -->
                <div id="notifications-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">خبرتیاوې تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="appointment_reminder_hours" class="block text-sm font-medium text-gray-700 mb-2">
                                د ملاقات یادونې ساعتونه
                            </label>
                            <input type="number" id="appointment_reminder_hours" name="appointment_reminder_hours" value="{{ old('appointment_reminder_hours', $appointmentReminderHours) }}" min="1" max="168"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('appointment_reminder_hours')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="payment_reminder_days" class="block text-sm font-medium text-gray-700 mb-2">
                                د تادیې یادونې ورځې
                            </label>
                            <input type="number" id="payment_reminder_days" name="payment_reminder_days" value="{{ old('payment_reminder_days', $paymentReminderDays) }}" min="1" max="90"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('payment_reminder_days')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="email_notifications_enabled" name="email_notifications_enabled" value="1" {{ old('email_notifications_enabled', $emailNotificationsEnabled) ? 'checked' : '' }}
                                   class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                            <label for="email_notifications_enabled" class="ml-2 block text-sm text-gray-900">
                                ایمیل خبرتیاوې فعال کړئ
                            </label>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="sms_notifications_enabled" name="sms_notifications_enabled" value="1" {{ old('sms_notifications_enabled', $smsNotificationsEnabled) ? 'checked' : '' }}
                                   class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                            <label for="sms_notifications_enabled" class="ml-2 block text-sm text-gray-900">
                                SMS خبرتیاوې فعال کړئ
                            </label>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="whatsapp_notifications_enabled" name="whatsapp_notifications_enabled" value="1" {{ old('whatsapp_notifications_enabled', $whatsappNotificationsEnabled) ? 'checked' : '' }}
                                   class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                            <label for="whatsapp_notifications_enabled" class="ml-2 block text-sm text-gray-900">
                                WhatsApp خبرتیاوې فعال کړئ
                            </label>
                        </div>
                    </div>
                    @endif
                    @endif
                </div>

                <!-- Patients Settings Tab -->
                <div id="patients-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">ناروغان تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="patient_id_prefix" class="block text-sm font-medium text-gray-700 mb-2">
                                د ناروغ ID پریفیکس
                            </label>
                            <input type="text" id="patient_id_prefix" name="patient_id_prefix" value="{{ old('patient_id_prefix', $patientIdPrefix) }}" maxlength="10"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('patient_id_prefix')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="default_patient_status" class="block text-sm font-medium text-gray-700 mb-2">
                                ډیفالټ د ناروغ حالت
                            </label>
                            <select id="default_patient_status" name="default_patient_status"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                <option value="active" {{ $defaultPatientStatus == 'active' ? 'selected' : '' }}>فعال</option>
                                <option value="inactive" {{ $defaultPatientStatus == 'inactive' ? 'selected' : '' }}>غیر فعال</option>
                            </select>
                            @error('default_patient_status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="require_consent" name="require_consent" value="1" {{ old('require_consent', $requireConsent) ? 'checked' : '' }}
                                   class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                            <label for="require_consent" class="ml-2 block text-sm text-gray-900">
                                رضایت نامه اړینه ده
                            </label>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Treatments Settings Tab -->
                <div id="treatments-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">درملنه تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="default_treatment_duration" class="block text-sm font-medium text-gray-700 mb-2">
                                ډیفالټ د درملنې موده (دقیقې)
                            </label>
                            <input type="number" id="default_treatment_duration" name="default_treatment_duration" value="{{ old('default_treatment_duration', $defaultTreatmentDuration) }}" min="15" max="480"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('default_treatment_duration')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="default_follow_up_days" class="block text-sm font-medium text-gray-700 mb-2">
                                ډیفالټ د تعقیب ورځې
                            </label>
                            <input type="number" id="default_follow_up_days" name="default_follow_up_days" value="{{ old('default_follow_up_days', $defaultFollowUpDays) }}" min="1" max="365"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('default_follow_up_days')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="treatment_completion_reminder" class="block text-sm font-medium text-gray-700 mb-2">
                                د تکمیل یادونې ورځې
                            </label>
                            <input type="number" id="treatment_completion_reminder" name="treatment_completion_reminder" value="{{ old('treatment_completion_reminder', $treatmentCompletionReminder) }}" min="1" max="90"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('treatment_completion_reminder')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Doctor Salary Settings Tab -->
                <div id="doctor-salary-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">د ډاکټرانو معاش تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="space-y-6">
                        <!-- Base Salary Settings -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">بنسټیز معاش</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="default_doctor_base_salary" class="block text-sm font-medium text-gray-700 mb-2">
                                        ډیفالټ د ډاکټر بنسټیز معاش
                                    </label>
                                    <input type="number" id="default_doctor_base_salary" name="default_doctor_base_salary" value="{{ old('default_doctor_base_salary', $defaultDoctorBaseSalary) }}" min="0" step="1000"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('default_doctor_base_salary')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="salary_calculation_period" class="block text-sm font-medium text-gray-700 mb-2">
                                        د معاش محاسبه دوره
                                    </label>
                                    <select id="salary_calculation_period" name="salary_calculation_period"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                        <option value="monthly" {{ $salaryCalculationPeriod == 'monthly' ? 'selected' : '' }}>میاشتنی</option>
                                        <option value="weekly" {{ $salaryCalculationPeriod == 'weekly' ? 'selected' : '' }}>هفتوی</option>
                                        <option value="daily" {{ $salaryCalculationPeriod == 'daily' ? 'selected' : '' }}>ورځنی</option>
                                    </select>
                                    @error('salary_calculation_period')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Commission Settings -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">کمیسون نرخونه</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="treatment_commission_rate" class="block text-sm font-medium text-gray-700 mb-2">
                                        د درملنې کمیسون (%)
                                    </label>
                                    <input type="number" id="treatment_commission_rate" name="treatment_commission_rate" value="{{ old('treatment_commission_rate', $treatmentCommissionRate) }}" min="0" max="100" step="0.1"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('treatment_commission_rate')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="product_sales_commission" class="block text-sm font-medium text-gray-700 mb-2">
                                        د محصول پلور کمیسون (%)
                                    </label>
                                    <input type="number" id="product_sales_commission" name="product_sales_commission" value="{{ old('product_sales_commission', $productSalesCommission) }}" min="0" max="100" step="0.1"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('product_sales_commission')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="referral_commission" class="block text-sm font-medium text-gray-700 mb-2">
                                        د راجع کولو کمیسون (%)
                                    </label>
                                    <input type="number" id="referral_commission" name="referral_commission" value="{{ old('referral_commission', $referralCommission) }}" min="0" max="100" step="0.1"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('referral_commission')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Overtime & Leave Settings -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">اضافي کار او رخصتي تنظیمات</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                <div>
                                    <label for="overtime_rate" class="block text-sm font-medium text-gray-700 mb-2">
                                        د اضافي کار نرخ (فی ساعت)
                                    </label>
                                    <input type="number" id="overtime_rate" name="overtime_rate" value="{{ old('overtime_rate', $overtimeRate) }}" min="0" step="5"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('overtime_rate')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="leave_deduction_rate" class="block text-sm font-medium text-gray-700 mb-2">
                                        د رخصتي کمول نرخ (فی ورځ)
                                    </label>
                                    <input type="number" id="leave_deduction_rate" name="leave_deduction_rate" value="{{ old('leave_deduction_rate', $leaveDeductionRate) }}" min="0" step="10"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('leave_deduction_rate')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="bonus_eligibility_threshold" class="block text-sm font-medium text-gray-700 mb-2">
                                        د بونس وړتیا حد (میاشتنی عاید)
                                    </label>
                                    <input type="number" id="bonus_eligibility_threshold" name="bonus_eligibility_threshold" value="{{ old('bonus_eligibility_threshold', $bonusEligibilityThreshold) }}" min="0" step="1000"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('bonus_eligibility_threshold')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Leave Policy Settings -->
                            <div class="border-t pt-4">
                                <h5 class="text-sm font-medium text-gray-900 mb-3">د رخصتي پالیسي</h5>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div>
                                        <label for="annual_leave_days" class="block text-sm font-medium text-gray-700 mb-2">
                                            کلنۍ رخصتي (ورځې)
                                        </label>
                                        <input type="number" id="annual_leave_days" name="annual_leave_days" value="{{ old('annual_leave_days', $annualLeaveDays) }}" min="0" max="365"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                       @error('annual_leave_days')
                                           <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                       @enderror
                                   </div>

                                   <div>
                                       <label for="sick_leave_days" class="block text-sm font-medium text-gray-700 mb-2">
                                           ناروغي رخصتي (ورځې)
                                       </label>
                                       <input type="number" id="sick_leave_days" name="sick_leave_days" value="{{ old('sick_leave_days', $sickLeaveDays) }}" min="0" max="365"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                       @error('sick_leave_days')
                                           <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                       @enderror
                                   </div>

                                   <div>
                                       <label for="maternity_leave_days" class="block text-sm font-medium text-gray-700 mb-2">
                                           مور رخصتي (ورځې)
                                       </label>
                                       <input type="number" id="maternity_leave_days" name="maternity_leave_days" value="{{ old('maternity_leave_days', $maternityLeaveDays) }}" min="0" max="365"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                       @error('maternity_leave_days')
                                           <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                       @enderror
                                   </div>

                                   <div>
                                       <label for="emergency_leave_days" class="block text-sm font-medium text-gray-700 mb-2">
                                           بیړني رخصتي (ورځې)
                                       </label>
                                       <input type="number" id="emergency_leave_days" name="emergency_leave_days" value="{{ old('emergency_leave_days', $emergencyLeaveDays) }}" min="0" max="30"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                       @error('emergency_leave_days')
                                           <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                       @enderror
                                   </div>
                               </div>

                               <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                   <div>
                                       <label for="leave_carry_forward_limit" class="block text-sm font-medium text-gray-700 mb-2">
                                           د انتقال حد (ورځې)
                                       </label>
                                       <input type="number" id="leave_carry_forward_limit" name="leave_carry_forward_limit" value="{{ old('leave_carry_forward_limit', $leaveCarryForwardLimit) }}" min="0" max="30"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                       @error('leave_carry_forward_limit')
                                           <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                       @enderror
                                   </div>

                                   <div>
                                       <label for="leave_notice_period" class="block text-sm font-medium text-gray-700 mb-2">
                                       د خبرتیا موده (ورځې)
                                       </label>
                                       <input type="number" id="leave_notice_period" name="leave_notice_period" value="{{ old('leave_notice_period', $leaveNoticePeriod) }}" min="0" max="30"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                       @error('leave_notice_period')
                                           <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                       @enderror
                                   </div>

                                   <div class="flex items-center">
                                       <input type="checkbox" id="leave_requires_approval" name="leave_requires_approval" value="1" {{ old('leave_requires_approval', $leaveRequiresApproval) ? 'checked' : '' }}
                                              class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                       <label for="leave_requires_approval" class="ml-2 block text-sm text-gray-900">
                                           رخصتي ته تصویب اړین دی
                                       </label>
                                   </div>
                               </div>
                            </div>
                        </div>

                        <!-- Salary Payment Settings -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">د معاش تادیې تنظیمات</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="salary_payment_day" class="block text-sm font-medium text-gray-700 mb-2">
                                        د معاش تادیې ورځ (د میاشتې)
                                    </label>
                                    <input type="number" id="salary_payment_day" name="salary_payment_day" value="{{ old('salary_payment_day', $salaryPaymentDay) }}" min="1" max="31"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                   @error('salary_payment_day')
                                       <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                   @enderror
                               </div>

                               <div class="flex items-center">
                                   <input type="checkbox" id="auto_salary_calculation" name="auto_salary_calculation" value="1" {{ old('auto_salary_calculation', $autoSalaryCalculation) ? 'checked' : '' }}
                                          class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                   <label for="auto_salary_calculation" class="ml-2 block text-sm text-gray-900">
                                       اتوماتیک معاش محاسبه فعال کړئ
                                   </label>
                               </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Security Settings Tab -->
                <div id="security-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">امنیت تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="password_min_length" class="block text-sm font-medium text-gray-700 mb-2">
                                کمترین د پټنوم اوږدوالی
                            </label>
                            <input type="number" id="password_min_length" name="password_min_length" value="{{ old('password_min_length', $passwordMinLength) }}" min="6" max="32"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('password_min_length')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="session_timeout" class="block text-sm font-medium text-gray-700 mb-2">
                                د سیشن پای (دقیقې)
                            </label>
                            <input type="number" id="session_timeout" name="session_timeout" value="{{ old('session_timeout', $sessionTimeout) }}" min="15" max="480"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('session_timeout')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="two_factor_enabled" name="two_factor_enabled" value="1" {{ old('two_factor_enabled', $twoFactorEnabled) ? 'checked' : '' }}
                                   class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                            <label for="two_factor_enabled" class="ml-2 block text-sm text-gray-900">
                                دوه مرحله ای تصدیق فعال کړئ
                            </label>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Integrations Settings Tab -->
                <div id="integrations-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">ادغامونه تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="whatsapp_api_key" class="block text-sm font-medium text-gray-700 mb-2">
                                WhatsApp API کیلي
                            </label>
                            <input type="password" id="whatsapp_api_key" name="whatsapp_api_key" value="{{ old('whatsapp_api_key', $whatsappApiKey) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            @error('whatsapp_api_key')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email_service_provider" class="block text-sm font-medium text-gray-700 mb-2">
                                د ایمیل خدمت چمتو کوونکی
                            </label>
                            <select id="email_service_provider" name="email_service_provider"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                <option value="smtp" {{ $emailServiceProvider == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                <option value="mailgun" {{ $emailServiceProvider == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                <option value="sendgrid" {{ $emailServiceProvider == 'sendgrid' ? 'selected' : '' }}>SendGrid</option>
                            </select>
                            @error('email_service_provider')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="default_report_period" class="block text-sm font-medium text-gray-700 mb-2">
                                ډیفالټ د راپور موده
                            </label>
                            <select id="default_report_period" name="default_report_period"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                <option value="daily" {{ $defaultReportPeriod == 'daily' ? 'selected' : '' }}>ورځنی</option>
                                <option value="weekly" {{ $defaultReportPeriod == 'weekly' ? 'selected' : '' }}>هفتوی</option>
                                <option value="monthly" {{ $defaultReportPeriod == 'monthly' ? 'selected' : '' }}>میاشتنی</option>
                                <option value="quarterly" {{ $defaultReportPeriod == 'quarterly' ? 'selected' : '' }}>ربعوار</option>
                                <option value="yearly" {{ $defaultReportPeriod == 'yearly' ? 'selected' : '' }}>کلنی</option>
                            </select>
                            @error('default_report_period')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="backup_frequency" class="block text-sm font-medium text-gray-700 mb-2">
                                د بیک اپ فریکونسی
                            </label>
                            <select id="backup_frequency" name="backup_frequency"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                <option value="daily" {{ $backupFrequency == 'daily' ? 'selected' : '' }}>ورځنی</option>
                                <option value="weekly" {{ $backupFrequency == 'weekly' ? 'selected' : '' }}>هفتوی</option>
                                <option value="monthly" {{ $backupFrequency == 'monthly' ? 'selected' : '' }}>میاشتنی</option>
                            </select>
                            @error('backup_frequency')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="auto_backup_enabled" name="auto_backup_enabled" value="1" {{ old('auto_backup_enabled', $autoBackupEnabled) ? 'checked' : '' }}
                                   class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                            <label for="auto_backup_enabled" class="ml-2 block text-sm text-gray-900">
                                اتوماتیک بیک اپ فعال کړئ
                            </label>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- User Accounts Settings Tab -->
                <div id="user-accounts-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">د کاروونکو حسابونو تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="space-y-6">
                        <!-- Account Security Settings -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">د حساب امنیت تنظیمات</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="default_user_role" class="block text-sm font-medium text-gray-700 mb-2">
                                        ډیفالټ د کاروونکي رول
                                    </label>
                                    <select id="default_user_role" name="default_user_role"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                        <option value="staff" {{ $defaultUserRole == 'staff' ? 'selected' : '' }}>کارمند</option>
                                        <option value="receptionist" {{ $defaultUserRole == 'receptionist' ? 'selected' : '' }}>ریسیپشنسټ</option>
                                        <option value="doctor" {{ $defaultUserRole == 'doctor' ? 'selected' : '' }}>ډاکټر</option>
                                        <option value="admin" {{ $defaultUserRole == 'admin' ? 'selected' : '' }}>ادمین</option>
                                    </select>
                                    @error('default_user_role')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="account_lockout_threshold" class="block text-sm font-medium text-gray-700 mb-2">
                                        د حساب بندیدو حد (ناکامې هڅې)
                                    </label>
                                    <input type="number" id="account_lockout_threshold" name="account_lockout_threshold" value="{{ old('account_lockout_threshold', $accountLockoutThreshold) }}" min="1" max="10"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('account_lockout_threshold')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="account_lockout_duration" class="block text-sm font-medium text-gray-700 mb-2">
                                        د بندیدو موده (دقیقې)
                                    </label>
                                    <input type="number" id="account_lockout_duration" name="account_lockout_duration" value="{{ old('account_lockout_duration', $accountLockoutDuration) }}" min="5" max="1440"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('account_lockout_duration')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="session_timeout_minutes" class="block text-sm font-medium text-gray-700 mb-2">
                                        د سیشن پای (دقیقې)
                                    </label>
                                    <input type="number" id="session_timeout_minutes" name="session_timeout_minutes" value="{{ old('session_timeout_minutes', $sessionTimeoutMinutes) }}" min="15" max="480"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('session_timeout_minutes')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password_expiry_days" class="block text-sm font-medium text-gray-700 mb-2">
                                        د پټنوم ختمیدل (ورځې)
                                    </label>
                                    <input type="number" id="password_expiry_days" name="password_expiry_days" value="{{ old('password_expiry_days', $passwordExpiryDays) }}" min="30" max="365"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('password_expiry_days')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <div class="flex items-center">
                                    <input type="checkbox" id="require_strong_passwords" name="require_strong_passwords" value="1" {{ old('require_strong_passwords', $requireStrongPasswords) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="require_strong_passwords" class="ml-2 block text-sm text-gray-900">
                                        قوي پټنوم اړین دی
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" id="two_factor_required" name="two_factor_required" value="1" {{ old('two_factor_required', $twoFactorRequired) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="two_factor_required" class="ml-2 block text-sm text-gray-900">
                                        دوه مرحله ای تصدیق اړین دی
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Receipt Format Settings Tab -->
                <div id="receipt-format-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">د رسید فارمټ تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="space-y-6">
                        <!-- Receipt Header & Footer -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">د رسید سرلیک او فوټر</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="receipt_header_text" class="block text-sm font-medium text-gray-700 mb-2">
                                        د رسید سرلیک متن
                                    </label>
                                    <input type="text" id="receipt_header_text" name="receipt_header_text" value="{{ old('receipt_header_text', $receiptHeaderText) }}" maxlength="255"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('receipt_header_text')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="receipt_footer_text" class="block text-sm font-medium text-gray-700 mb-2">
                                        د رسید فوټر متن
                                    </label>
                                    <input type="text" id="receipt_footer_text" name="receipt_footer_text" value="{{ old('receipt_footer_text', $receiptFooterText) }}" maxlength="255"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-500 focus:border-transparent">
                                    @error('receipt_footer_text')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Receipt Display Options -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">د رسید ښودنه اختیارونه</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="receipt_paper_size" class="block text-sm font-medium text-gray-700 mb-2">
                                        د کاغذ اندازه
                                    </label>
                                    <select id="receipt_paper_size" name="receipt_paper_size"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                        <option value="a4" {{ $receiptPaperSize == 'a4' ? 'selected' : '' }}>A4</option>
                                        <option value="a5" {{ $receiptPaperSize == 'a5' ? 'selected' : '' }}>A5</option>
                                        <option value="letter" {{ $receiptPaperSize == 'letter' ? 'selected' : '' }}>Letter</option>
                                    </select>
                                    @error('receipt_paper_size')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="receipt_font_size" class="block text-sm font-medium text-gray-700 mb-2">
                                        د فونټ اندازه
                                    </label>
                                    <select id="receipt_font_size" name="receipt_font_size"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                        <option value="small" {{ $receiptFontSize == 'small' ? 'selected' : '' }}>کوچنی</option>
                                        <option value="medium" {{ $receiptFontSize == 'medium' ? 'selected' : '' }}>منځنی</option>
                                        <option value="large" {{ $receiptFontSize == 'large' ? 'selected' : '' }}>لوی</option>
                                    </select>
                                    @error('receipt_font_size')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                <div class="flex items-center">
                                    <input type="checkbox" id="receipt_logo_enabled" name="receipt_logo_enabled" value="1" {{ old('receipt_logo_enabled', $receiptLogoEnabled) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="receipt_logo_enabled" class="ml-2 block text-sm text-gray-900">
                                        لوګو ښودل
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" id="receipt_show_tax_details" name="receipt_show_tax_details" value="1" {{ old('receipt_show_tax_details', $receiptShowTaxDetails) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="receipt_show_tax_details" class="ml-2 block text-sm text-gray-900">
                                        د مالیې تفصیلات ښودل
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" id="receipt_show_discounts" name="receipt_show_discounts" value="1" {{ old('receipt_show_discounts', $receiptShowDiscounts) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="receipt_show_discounts" class="ml-2 block text-sm text-gray-900">
                                        تخفیفونه ښودل
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Discount Policy Settings Tab -->
                <div id="discount-policy-tab" class="tab-content p-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">د تخفیف پالیسي تنظیمات</h3>

                    @if(Auth::user()->role === 'admin')
                    <div class="space-y-6">
                        <!-- General Discount Settings -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">عمومی د تخفیف تنظیمات</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="max_discount_percentage" class="block text-sm font-medium text-gray-700 mb-2">
                                        اعظمي تخفیف (%)
                                    </label>
                                    <input type="number" id="max_discount_percentage" name="max_discount_percentage" value="{{ old('max_discount_percentage', $maxDiscountPercentage) }}" min="0" max="100" step="0.1"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                                    @error('max_discount_percentage')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div class="flex items-center">
                                    <input type="checkbox" id="discount_enabled" name="discount_enabled" value="1" {{ old('discount_enabled', $discountEnabled) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="discount_enabled" class="ml-2 block text-sm text-gray-900">
                                        تخفیف فعال کړئ
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" id="discount_requires_approval" name="discount_requires_approval" value="1" {{ old('discount_requires_approval', $discountRequiresApproval) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="discount_requires_approval" class="ml-2 block text-sm text-gray-900">
                                        تخفیف ته تصویب اړین دی
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Discount Types -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-4">د تخفیف ډولونه</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex items-center">
                                    <input type="checkbox" id="loyalty_discount_enabled" name="loyalty_discount_enabled" value="1" {{ old('loyalty_discount_enabled', $loyaltyDiscountEnabled) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="loyalty_discount_enabled" class="ml-2 block text-sm text-gray-900">
                                        د وفادارۍ تخفیف فعال کړئ
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" id="seasonal_discount_enabled" name="seasonal_discount_enabled" value="1" {{ old('seasonal_discount_enabled', $seasonalDiscountEnabled) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="seasonal_discount_enabled" class="ml-2 block text-sm text-gray-900">
                                        د موسمي تخفیف فعال کړئ
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" id="bulk_discount_enabled" name="bulk_discount_enabled" value="1" {{ old('bulk_discount_enabled', $bulkDiscountEnabled) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="bulk_discount_enabled" class="ml-2 block text-sm text-gray-900">
                                        د bulk تخفیف فعال کړئ
                                    </label>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" id="referral_discount_enabled" name="referral_discount_enabled" value="1" {{ old('referral_discount_enabled', $referralDiscountEnabled) ? 'checked' : '' }}
                                           class="h-4 w-4 text-clinic-600 focus:ring-clinic-500 border-gray-300 rounded">
                                    <label for="referral_discount_enabled" class="ml-2 block text-sm text-gray-900">
                                        د راجع کولو تخفیف فعال کړئ
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Submit Button -->
                <div class="px-8 py-6 bg-gradient-to-r from-gray-50 to-blue-50 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <div class="text-sm">
                            <span class="inline-flex items-center save-indicator text-green-600">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                ټول بدلونونه خوندي کیږي
                            </span>
                        </div>
                        <div class="flex space-x-3">
                            <button type="button" onclick="resetForm()"
                                    class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all duration-200 flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span>بیا تنظیمول</span>
                            </button>
                            <button type="submit"
                                    class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 flex items-center space-x-2 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="font-semibold">ذخیره کول</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent any default form submission
            event.stopPropagation(); // Prevent event bubbling
            // Remove active class from all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('active', 'text-blue-600', 'border-blue-600', 'bg-white');
                btn.classList.add('text-gray-600', 'border-transparent', 'bg-gray-50', 'hover:bg-white', 'hover:text-gray-900');
            });

            // Hide all tab contents
            tabContents.forEach(content => content.classList.add('hidden'));

            // Add active class to clicked button
            button.classList.add('active', 'text-blue-600', 'border-blue-600', 'bg-white');
            button.classList.remove('text-gray-600', 'border-transparent', 'bg-gray-50', 'hover:bg-white', 'hover:text-gray-900');

            // Show corresponding tab content
            const tabId = button.getAttribute('data-tab') + '-tab';
            const targetContent = document.getElementById(tabId);
            if (targetContent) {
                targetContent.classList.remove('hidden');
            }
        });
    });
});

// Reset form function
function resetForm() {
    if (confirm('آیا غواړئ چې ټولې بدلونونه بیرته تنظیم کړئ؟')) {
        document.querySelector('form').reset();
        // Reset tab to first tab
        const firstTab = document.querySelector('.tab-button[data-tab="general"]');
        if (firstTab) {
            firstTab.click();
        }
    }
}

// Simple form interaction
function resetForm() {
    if (confirm('آیا غواړئ چې ټول بدلونونه بیرته تنظیم کړئ؟')) {
        document.querySelector('form').reset();
        // Reset to first tab
        const firstTab = document.querySelector('.tab-button[data-tab="general"]');
        if (firstTab) {
            firstTab.click();
        }
    }
}
</script>
@endsection
