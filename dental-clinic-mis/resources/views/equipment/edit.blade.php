@extends('layouts.app')

@section('title', 'Edit Equipment')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $equipment->name }} سمول</h1>
                    <p class="mt-2 text-gray-600">د سامان معلومات تازه کړئ</p>
                </div>
                <a href="{{ route('equipments.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    شاته
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form method="POST" action="{{ route('equipments.update', $equipment) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">نوم <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $equipment->name) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('name') border-red-500 @enderror"
                               required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700">کټګوري <span class="text-red-500">*</span></label>
                        <select name="category" id="category"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('category') border-red-500 @enderror"
                                required>
                            <option value="">انتخاب کړئ</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ old('category', $equipment->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Model -->
                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-700">ماډل</label>
                        <input type="text" name="model" id="model" value="{{ old('model', $equipment->model) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('model')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Brand -->
                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-700">برانډ</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand', $equipment->brand) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('brand')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Serial Number -->
                    <div>
                        <label for="serial_number" class="block text-sm font-medium text-gray-700">سریال نمبر</label>
                        <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number', $equipment->serial_number) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('serial_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Purchase Date -->
                    <div>
                        <label for="purchase_date" class="block text-sm font-medium text-gray-700">د خریداري نېټه <span class="text-red-500">*</span></label>
                        <input type="date" name="purchase_date" id="purchase_date" value="{{ old('purchase_date', $equipment->purchase_date ? $equipment->purchase_date->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('purchase_date') border-red-500 @enderror"
                               required>
                        @error('purchase_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Purchase Cost -->
                    <div>
                        <label for="purchase_cost" class="block text-sm font-medium text-gray-700">د خریداري قیمت <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="purchase_cost" id="purchase_cost" value="{{ old('purchase_cost', $equipment->purchase_cost) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('purchase_cost') border-red-500 @enderror"
                               required>
                        @error('purchase_cost')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Supplier Name -->
                    <div>
                        <label for="supplier_name" class="block text-sm font-medium text-gray-700">د عرضه کوونکي نوم</label>
                        <input type="text" name="supplier_name" id="supplier_name" value="{{ old('supplier_name', $equipment->supplier_name) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('supplier_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Warranty Period Months -->
                    <div>
                        <label for="warranty_period_months" class="block text-sm font-medium text-gray-700">د ضمانت موده (میاشتې)</label>
                        <input type="number" name="warranty_period_months" id="warranty_period_months" value="{{ old('warranty_period_months', $equipment->warranty_period_months) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('warranty_period_months')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Warranty Expiry Date -->
                    <div>
                        <label for="warranty_expiry_date" class="block text-sm font-medium text-gray-700">د ضمانت ختمېدو نېټه</label>
                        <input type="date" name="warranty_expiry_date" id="warranty_expiry_date" value="{{ old('warranty_expiry_date', $equipment->warranty_expiry_date ? $equipment->warranty_expiry_date->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('warranty_expiry_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">حالت <span class="text-red-500">*</span></label>
                        <select name="status" id="status"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent @error('status') border-red-500 @enderror"
                                required>
                            <option value="">انتخاب کړئ</option>
                            <option value="working" {{ old('status', $equipment->status) == 'working' ? 'selected' : '' }}>کاري</option>
                            <option value="broken" {{ old('status', $equipment->status) == 'broken' ? 'selected' : '' }}>خراب</option>
                            <option value="under_maintenance" {{ old('status', $equipment->status) == 'under_maintenance' ? 'selected' : '' }}>په مرمت کې</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Maintenance Schedule -->
                    <div>
                        <label for="maintenance_schedule" class="block text-sm font-medium text-gray-700">د ساتنې شیډول</label>
                        <textarea name="maintenance_schedule" id="maintenance_schedule" rows="3"
                                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">{{ old('maintenance_schedule', $equipment->maintenance_schedule) }}</textarea>
                        @error('maintenance_schedule')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Last Maintenance Date -->
                    <div>
                        <label for="last_maintenance_date" class="block text-sm font-medium text-gray-700">د وروستي ساتنې نېټه</label>
                        <input type="date" name="last_maintenance_date" id="last_maintenance_date" value="{{ old('last_maintenance_date', $equipment->last_maintenance_date ? $equipment->last_maintenance_date->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('last_maintenance_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Next Maintenance Date -->
                    <div>
                        <label for="next_maintenance_date" class="block text-sm font-medium text-gray-700">د بل ساتنې نېټه</label>
                        <input type="date" name="next_maintenance_date" id="next_maintenance_date" value="{{ old('next_maintenance_date', $equipment->next_maintenance_date ? $equipment->next_maintenance_date->format('Y-m-d') : '') }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('next_maintenance_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700">ځای</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $equipment->location) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('location')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Responsible Person -->
                    <div>
                        <label for="responsible_person" class="block text-sm font-medium text-gray-700">مسؤل شخص</label>
                        <input type="text" name="responsible_person" id="responsible_person" value="{{ old('responsible_person', $equipment->responsible_person) }}"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                        @error('responsible_person')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">یادښتونه</label>
                    <textarea name="notes" id="notes" rows="4"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">{{ old('notes', $equipment->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-clinic-600 hover:bg-clinic-700 text-white px-6 py-3 rounded-lg transition-colors duration-200 flex items-center">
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