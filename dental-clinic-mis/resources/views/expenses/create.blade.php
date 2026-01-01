@extends('layouts.app')

@section('title', 'نوی مصرف اضافه کړئ')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">نوی مصرف اضافه کړئ</h1>

    <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-8">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">نیټه <span class="text-red-500">*</span></label>
                <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د مصرف ډول/کټګوري <span class="text-red-500">*</span></label>
                <select name="category" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="salaries" {{ old('category') == 'salaries' ? 'selected' : '' }}>معاشونه</option>
                    <option value="rent" {{ old('category') == 'rent' ? 'selected' : '' }}>کرایه</option>
                    <option value="electricity_water_gas" {{ old('category') == 'electricity_water_gas' ? 'selected' : '' }}>بريښنا/اوبه/ګاز</option>
                    <option value="supplies_purchase" {{ old('category') == 'supplies_purchase' ? 'selected' : '' }}>د سامانونو پیرود</option>
                    <option value="material_purchase" {{ old('category') == 'material_purchase' ? 'selected' : '' }}>د موادو خریداري</option>
                    <option value="maintenance_repair" {{ old('category') == 'maintenance_repair' ? 'selected' : '' }}>د ساتنې/مرمت</option>
                    <option value="lab_costs" {{ old('category') == 'lab_costs' ? 'selected' : '' }}>د لابراتوار لګښتونه</option>
                    <option value="medicine_purchase" {{ old('category') == 'medicine_purchase' ? 'selected' : '' }}>د دواګانو خریداري</option>
                    <option value="transport" {{ old('category') == 'transport' ? 'selected' : '' }}>ټرانسپورټ</option>
                    <option value="marketing_advertising" {{ old('category') == 'marketing_advertising' ? 'selected' : '' }}>مارکیټینګ/اعلانات</option>
                    <option value="internet_phone" {{ old('category') == 'internet_phone' ? 'selected' : '' }}>انترنیټ/تلیفون</option>
                    <option value="cleaning" {{ old('category') == 'cleaning' ? 'selected' : '' }}>د صفایي لګښتونه</option>
                    <option value="commission" {{ old('category') == 'commission' ? 'selected' : '' }}>کمیشن</option>
                    <option value="tax" {{ old('category') == 'tax' ? 'selected' : '' }}>ټکس</option>
                    <option value="insurance" {{ old('category') == 'insurance' ? 'selected' : '' }}>بیمه</option>
                    <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>بل مصارف</option>
                </select>
                @error('category') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">اندازه <span class="text-red-500">*</span></label>
                <input type="number" name="amount" value="{{ old('amount') }}" step="0.01" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تادیې میتود</label>
                <select name="payment_method" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">
                    <option value="">انتخاب کړئ</option>
                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>نغدي</option>
                    <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>چیک</option>
                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>بانک انتقال</option>
                </select>
                @error('payment_method') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تادیې وصول کوونکی <span class="text-red-500">*</span></label>
                <input type="text" name="paid_to" value="{{ old('paid_to') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                @error('paid_to') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د بل/رسید شمېره</label>
                <input type="text" name="bill_number" value="{{ old('bill_number') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">
                @error('bill_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د منظور کوونکي نوم</label>
                <input type="text" name="approved_by" value="{{ old('approved_by') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">
                @error('approved_by') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالت <span class="text-red-500">*</span></label>
                <select name="status" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
                    <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>معلقه</option>
                    <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>تادیه شوې</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">تفصیل/بیان <span class="text-red-500">*</span></label>
            <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500" required>{{ old('description') }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">یادښتونه</label>
            <textarea name="notes" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">{{ old('notes') }}</textarea>
            @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">اسناد (عکس/PDF)</label>
            <input type="file" name="documents[]" multiple accept="image/*,.pdf" class="w-full border rounded-lg px-4 py-2 focus:ring-red-500 focus:border-red-500">
            <p class="text-sm text-gray-500 mt-1">تاسو کولی شئ څو فایلونه انتخاب کړئ (JPG, PNG, PDF)</p>
            @error('documents') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            @error('documents.*') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition-colors duration-200">ذخیره کړئ</button>
            <a href="{{ route('expenses.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition-colors duration-200">بیرته</a>
        </div>
    </form>
</div>
@endsection