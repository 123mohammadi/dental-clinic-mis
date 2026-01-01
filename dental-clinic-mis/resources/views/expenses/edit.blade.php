@extends('layouts.app')

@section('title', 'د مصرف سمول')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">د مصرف سمول</h1>

    <form method="POST" action="{{ route('expenses.update', $expense) }}" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">نیټه <span class="text-red-500">*</span></label>
                <input type="date" name="date" value="{{ old('date', $expense->date->format('Y-m-d')) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د مصرف ډول/کټګوري <span class="text-red-500">*</span></label>
                <select name="category" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="salaries" {{ old('category', $expense->category) == 'salaries' ? 'selected' : '' }}>معاشونه</option>
                    <option value="rent" {{ old('category', $expense->category) == 'rent' ? 'selected' : '' }}>کرایه</option>
                    <option value="electricity_water_gas" {{ old('category', $expense->category) == 'electricity_water_gas' ? 'selected' : '' }}>بريښنا/اوبه/ګاز</option>
                    <option value="supplies_purchase" {{ old('category', $expense->category) == 'supplies_purchase' ? 'selected' : '' }}>د سامانونو پیرود</option>
                    <option value="material_purchase" {{ old('category', $expense->category) == 'material_purchase' ? 'selected' : '' }}>د موادو خریداري</option>
                    <option value="maintenance_repair" {{ old('category', $expense->category) == 'maintenance_repair' ? 'selected' : '' }}>د ساتنې/مرمت</option>
                    <option value="lab_costs" {{ old('category', $expense->category) == 'lab_costs' ? 'selected' : '' }}>د لابراتوار لګښتونه</option>
                    <option value="medicine_purchase" {{ old('category', $expense->category) == 'medicine_purchase' ? 'selected' : '' }}>د دواګانو خریداري</option>
                    <option value="transport" {{ old('category', $expense->category) == 'transport' ? 'selected' : '' }}>ټرانسپورټ</option>
                    <option value="marketing_advertising" {{ old('category', $expense->category) == 'marketing_advertising' ? 'selected' : '' }}>مارکیټینګ/اعلانات</option>
                    <option value="internet_phone" {{ old('category', $expense->category) == 'internet_phone' ? 'selected' : '' }}>انترنیټ/تلیفون</option>
                    <option value="cleaning" {{ old('category', $expense->category) == 'cleaning' ? 'selected' : '' }}>د صفایي لګښتونه</option>
                    <option value="commission" {{ old('category', $expense->category) == 'commission' ? 'selected' : '' }}>کمیشن</option>
                    <option value="tax" {{ old('category', $expense->category) == 'tax' ? 'selected' : '' }}>ټکس</option>
                    <option value="insurance" {{ old('category', $expense->category) == 'insurance' ? 'selected' : '' }}>بیمه</option>
                    <option value="other" {{ old('category', $expense->category) == 'other' ? 'selected' : '' }}>بل مصارف</option>
                </select>
                @error('category') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">اندازه <span class="text-red-500">*</span></label>
                <input type="number" name="amount" value="{{ old('amount', $expense->amount) }}" step="0.01" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تادیې میتود</label>
                <select name="payment_method" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">
                    <option value="">انتخاب کړئ</option>
                    <option value="cash" {{ old('payment_method', $expense->payment_method) == 'cash' ? 'selected' : '' }}>نغدي</option>
                    <option value="check" {{ old('payment_method', $expense->payment_method) == 'check' ? 'selected' : '' }}>چیک</option>
                    <option value="bank_transfer" {{ old('payment_method', $expense->payment_method) == 'bank_transfer' ? 'selected' : '' }}>بانک انتقال</option>
                </select>
                @error('payment_method') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تادیې وصول کوونکی <span class="text-red-500">*</span></label>
                <input type="text" name="paid_to" value="{{ old('paid_to', $expense->paid_to) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                @error('paid_to') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د بل/رسید شمېره</label>
                <input type="text" name="bill_number" value="{{ old('bill_number', $expense->bill_number) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">
                @error('bill_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د منظور کوونکي نوم</label>
                <input type="text" name="approved_by" value="{{ old('approved_by', $expense->approved_by) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">
                @error('approved_by') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالت <span class="text-red-500">*</span></label>
                <select name="status" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                    <option value="pending" {{ old('status', $expense->status) == 'pending' ? 'selected' : '' }}>معلقه</option>
                    <option value="paid" {{ old('status', $expense->status) == 'paid' ? 'selected' : '' }}>تادیه شوې</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">تفصیل/بیان <span class="text-red-500">*</span></label>
            <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>{{ old('description', $expense->description) }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">یادښتونه</label>
            <textarea name="notes" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">{{ old('notes', $expense->notes) }}</textarea>
            @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">اسناد (عکس/PDF)</label>
            <input type="file" name="documents[]" multiple accept="image/*,.pdf" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">
            <p class="text-sm text-gray-500 mt-1">تاسو کولی شئ څو فایلونه انتخاب کړئ (JPG, PNG, PDF)</p>
            @if($expense->documents && count($expense->documents_array) > 0)
                <div class="mt-2">
                    <p class="text-sm font-medium text-gray-700">موجود اسناد:</p>
                    <div class="flex flex-wrap gap-2 mt-1">
                        @foreach($expense->documents_array as $document)
                            <a href="{{ Storage::url($document['path']) }}" target="_blank" class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800 hover:bg-blue-200">
                                {{ $document['name'] }}
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
            @error('documents') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            @error('documents.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition-colors duration-200">تازه کړئ</button>
            <a href="{{ route('expenses.show', $expense) }}" class="bg-blue-500 text-white px-8 py-3 rounded-lg hover:bg-blue-600 transition-colors duration-200">لیدل</a>
            <a href="{{ route('expenses.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition-colors duration-200">بیرته</a>
        </div>
    </form>
</div>
@endsection