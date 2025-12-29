@extends('layouts.app')

@section('title', 'د توکي ایډیټ کول')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <h1 class="text-2xl font-bold text-indigo-700 mb-8">د توکي ایډیټ کول: {{ $inventory->item_name }}</h1>

    <form action="{{ route('inventory.update', $inventory) }}" method="POST" class="bg-white shadow rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د توکي نوم *</label>
                <input type="text" name="item_name" value="{{ old('item_name', $inventory->item_name) }}" required
                       class="w-full border rounded px-4 py-2 @error('item_name') border-red-500 @enderror">
                @error('item_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">کټګوري *</label>
                <select name="category" required class="w-full border rounded px-4 py-2">
                    <option value="medicine" {{ old('category', $inventory->category) == 'medicine' ? 'selected' : '' }}>درمل</option>
                    <option value="tool" {{ old('category', $inventory->category) == 'tool' ? 'selected' : '' }}>آلات</option>
                    <option value="material" {{ old('category', $inventory->category) == 'material' ? 'selected' : '' }}>متریال</option>
                    <option value="other" {{ old('category', $inventory->category) == 'other' ? 'selected' : '' }}>نور</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">مقدار *</label>
                <input type="number" name="quantity" value="{{ old('quantity', $inventory->quantity) }}" min="0" required
                       class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ریورډر لیول *</label>
                <input type="number" name="reorder_level" value="{{ old('reorder_level', $inventory->reorder_level) }}" min="1" required
                       class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د یونټ قیمت *</label>
                <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price', $inventory->unit_price) }}" min="0" required
                       class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">بارکوډ (اختیاري)</label>
                <input type="text" name="barcode" value="{{ old('barcode', $inventory->barcode) }}"
                       class="w-full border rounded px-4 py-2">
                @error('barcode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">سپلایر</label>
                <input type="text" name="supplier" value="{{ old('supplier', $inventory->supplier) }}"
                       class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د ختمیدو نیټه</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', $inventory->expiry_date?->format('Y-m-d')) }}"
                       class="w-full border rounded px-4 py-2">
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">تشریح</label>
            <textarea name="description" rows="4" class="w-full border rounded px-4 py-2">{{ old('description', $inventory->description) }}</textarea>
        </div>

        <div class="text-right mt-8">
            <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded hover:bg-indigo-700">
                اپډیټ کړئ
            </button>
            <a href="{{ route('inventory.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded ml-4 hover:bg-gray-600">
                بیرته
            </a>
        </div>
    </form>
</div>
@endsection