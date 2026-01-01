@extends('layouts.app')

@section('title', 'د ساتنې ریکارډ سمول')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">د ساتنې ریکارډ سمول</h1>
                    <p class="mt-2 text-gray-600">د سامان ساتنې ریکارډ کې بدلون راوستئ</p>
                </div>
                <a href="{{ route('maintenance.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بیرته
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form method="POST" action="{{ route('maintenance.update', $maintenance) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Equipment -->
                    <div>
                        <label for="equipment_id" class="block text-sm font-medium text-gray-700 mb-2">
                            سامان <span class="text-red-500">*</span>
                        </label>
                        <select id="equipment_id" name="equipment_id"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('equipment_id') border-red-500 @enderror">
                            <option value="">سامان انتخاب کړئ</option>
                            @foreach($equipments as $equipment)
                                <option value="{{ $equipment->id }}" {{ old('equipment_id', $maintenance->equipment_id) == $equipment->id ? 'selected' : '' }}>
                                    {{ $equipment->name }} - {{ $equipment->model }}
                                </option>
                            @endforeach
                        </select>
                        @error('equipment_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Maintenance Date -->
                    <div>
                        <label for="maintenance_date" class="block text-sm font-medium text-gray-700 mb-2">
                            د ساتنې نېټه <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="maintenance_date" name="maintenance_date" value="{{ old('maintenance_date', $maintenance->maintenance_date->format('Y-m-d')) }}"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('maintenance_date') border-red-500 @enderror">
                        @error('maintenance_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Maintenance Type -->
                    <div>
                        <label for="maintenance_type" class="block text-sm font-medium text-gray-700 mb-2">
                            د ساتنې ډول <span class="text-red-500">*</span>
                        </label>
                        <select id="maintenance_type" name="maintenance_type"
                                class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('maintenance_type') border-red-500 @enderror">
                            <option value="">ډول انتخاب کړئ</option>
                            <option value="routine" {{ old('maintenance_type', $maintenance->maintenance_type) == 'routine' ? 'selected' : '' }}>معمولی</option>
                            <option value="repair" {{ old('maintenance_type', $maintenance->maintenance_type) == 'repair' ? 'selected' : '' }}>مرمت</option>
                            <option value="emergency" {{ old('maintenance_type', $maintenance->maintenance_type) == 'emergency' ? 'selected' : '' }}>بیړنی</option>
                        </select>
                        @error('maintenance_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Cost -->
                    <div>
                        <label for="cost" class="block text-sm font-medium text-gray-700 mb-2">
                            لګښت (AFN)
                        </label>
                        <input type="number" id="cost" name="cost" value="{{ old('cost', $maintenance->cost) }}" step="0.01" min="0"
                               placeholder="0.00"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('cost') border-red-500 @enderror">
                        @error('cost')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Technician Name -->
                    <div>
                        <label for="technician_name" class="block text-sm font-medium text-gray-700 mb-2">
                            د تخنیکر نوم
                        </label>
                        <input type="text" id="technician_name" name="technician_name" value="{{ old('technician_name', $maintenance->technician_name) }}"
                               placeholder="د تخنیکر نوم"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('technician_name') border-red-500 @enderror">
                        @error('technician_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Company Name -->
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">
                            د شرکت نوم (که بهرني وي)
                        </label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $maintenance->company_name) }}"
                               placeholder="د شرکت نوم"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('company_name') border-red-500 @enderror">
                        @error('company_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Next Maintenance Date -->
                    <div>
                        <label for="next_maintenance_date" class="block text-sm font-medium text-gray-700 mb-2">
                            د بل ساتنې نېټه
                        </label>
                        <input type="date" id="next_maintenance_date" name="next_maintenance_date" value="{{ old('next_maintenance_date', $maintenance->next_maintenance_date?->format('Y-m-d')) }}"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('next_maintenance_date') border-red-500 @enderror">
                        @error('next_maintenance_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Problem Description -->
                <div>
                    <label for="problem_description" class="block text-sm font-medium text-gray-700 mb-2">
                        ستونزه/تفصیل
                    </label>
                    <textarea id="problem_description" name="problem_description" rows="3"
                              placeholder="د ستونزې تفصیل..."
                              class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('problem_description') border-red-500 @enderror">{{ old('problem_description', $maintenance->problem_description) }}</textarea>
                    @error('problem_description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Work Done -->
                <div>
                    <label for="work_done" class="block text-sm font-medium text-gray-700 mb-2">
                        د کار تفصیل
                    </label>
                    <textarea id="work_done" name="work_done" rows="3"
                              placeholder="د ترسره شوي کار تفصیل..."
                              class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('work_done') border-red-500 @enderror">{{ old('work_done', $maintenance->work_done) }}</textarea>
                    @error('work_done')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Parts Used -->
                <div>
                    <label for="parts_used" class="block text-sm font-medium text-gray-700 mb-2">
                        استعمال شوي پرزې
                    </label>
                    <textarea id="parts_used" name="parts_used" rows="2"
                              placeholder="استعمال شوي پرزې..."
                              class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('parts_used') border-red-500 @enderror">{{ old('parts_used', $maintenance->parts_used) }}</textarea>
                    @error('parts_used')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        یادښتونه
                    </label>
                    <textarea id="notes" name="notes" rows="2"
                              placeholder="اضافي یادښتونه..."
                              class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('notes') border-red-500 @enderror">{{ old('notes', $maintenance->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('maintenance.index') }}"
                       class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors duration-200">
                        لغوه
                    </a>
                    <button type="submit"
                            class="px-6 py-2 bg-clinic-600 text-white rounded-lg hover:bg-clinic-700 transition-colors duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        تازه کړئ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection