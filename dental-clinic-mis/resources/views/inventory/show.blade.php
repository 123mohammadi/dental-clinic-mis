@extends('layouts.app')

@section('title', 'د توکي تفصیل: ' . $inventory->item_name)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="bg-white shadow-lg rounded-lg p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-indigo-700">{{ $inventory->item_name }}</h1>
            <div>
                <a href="{{ route('inventory.edit', $inventory) }}" class="bg-yellow-600 text-white px-6 py-2 rounded hover:bg-yellow-700 mr-2">
                    ایډیټ
                </a>
                <a href="{{ route('inventory.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                    بیرته لیست ته
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <div>
                <p><strong>کټګوري:</strong> {{ __($inventory->category) }}</p>
                <p><strong>مقدار موجود:</strong> <span class="text-2xl font-bold {{ $inventory->is_low_stock ? 'text-red-600' : 'text-green-600' }}">{{ $inventory->quantity }}</span></p>
                <p><strong>ریورډر لیول:</strong> {{ $inventory->reorder_level }}</p>
                @if($inventory->is_low_stock)
                    <p class="mt-4 text-red-600 font-semibold text-lg">⚠️ کم سټاک! ژر نوي سټاک اضافه کړئ.</p>
                @endif
            </div>
            <div>
                <p><strong>د یونټ قیمت:</strong> {{ number_format($inventory->unit_price, 2) }} AFN</p>
                <p><strong>ټول ارزښت:</strong> {{ number_format($inventory->quantity * $inventory->unit_price, 2) }} AFN</p>
                <p><strong>سپلایر:</strong> {{ $inventory->supplier ?? 'نشته' }}</p>
                <p><strong>بارکوډ:</strong> {{ $inventory->barcode ?? 'نشته' }}</p>
                <p><strong>د ختمیدو نیټه:</strong> {{ $inventory->expiry_date?->format('Y-m-d') ?? 'نشته' }}</p>
            </div>
        </div>

        @if($inventory->description)
        <div class="mb-8">
            <strong>تشریح:</strong>
            <p class="mt-2 whitespace-pre-wrap">{{ $inventory->description }}</p>
        </div>
        @endif

        <!-- د سټاک تنظیم کول -->
        <div class="bg-gray-50 p-6 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">د سټاک تنظیم کول (زیاتول یا کمول)</h3>
            <form action="{{ route('inventory.adjust', $inventory) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">تغیر (+ یا -)</label>
                    <input type="number" name="adjustment" required placeholder="مثال: +10 یا -5"
                           class="w-full border rounded px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">سبب (اختیاري)</label>
                    <input type="text" name="reason" placeholder="مثال: نوي خرید، استعمال"
                           class="w-full border rounded px-4 py-2">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded hover:bg-blue-700 w-full">
                        تنظیم کړئ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection