@extends('layouts.app')

@section('title', 'د عاید سمول')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">د عاید سمول</h1>

    <form method="POST" action="{{ route('revenues.update', $revenue) }}" class="bg-white shadow rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">نیټه <span class="text-red-500">*</span></label>
                <input type="date" name="date" value="{{ old('date', $revenue->date->format('Y-m-d')) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د عواید سرچینه <span class="text-red-500">*</span></label>
                <select name="source" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="patient_treatment" {{ old('source', $revenue->source) == 'patient_treatment' ? 'selected' : '' }}>د ناروغانو درملنه</option>
                    <option value="lab_services" {{ old('source', $revenue->source) == 'lab_services' ? 'selected' : '' }}>د لابراتوار خدمات</option>
                    <option value="medicine_sales" {{ old('source', $revenue->source) == 'medicine_sales' ? 'selected' : '' }}>د دواګانو پلور</option>
                    <option value="other" {{ old('source', $revenue->source) == 'other' ? 'selected' : '' }}>بل</option>
                </select>
                @error('source') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ناروغ (اختیاري)</label>
                <select name="patient_id" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                    <option value="">انتخاب کړئ</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id', $revenue->patient_id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} ({{ $patient->patient_id }})
                        </option>
                    @endforeach
                </select>
                @error('patient_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">اندازه <span class="text-red-500">*</span></label>
                <input type="number" name="amount" value="{{ old('amount', $revenue->amount) }}" step="0.01" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تادیې میتود</label>
                <select name="payment_method" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                    <option value="">انتخاب کړئ</option>
                    <option value="cash" {{ old('payment_method', $revenue->payment_method) == 'cash' ? 'selected' : '' }}>نغدي</option>
                    <option value="card" {{ old('payment_method', $revenue->payment_method) == 'card' ? 'selected' : '' }}>کارت</option>
                    <option value="bank_transfer" {{ old('payment_method', $revenue->payment_method) == 'bank_transfer' ? 'selected' : '' }}>بانک انتقال</option>
                    <option value="check" {{ old('payment_method', $revenue->payment_method) == 'check' ? 'selected' : '' }}>چیک</option>
                    <option value="online" {{ old('payment_method', $revenue->payment_method) == 'online' ? 'selected' : '' }}>آنلاین</option>
                </select>
                @error('payment_method') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د مرجع شمېره</label>
                <input type="text" name="reference_number" value="{{ old('reference_number', $revenue->reference_number) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('reference_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">رسید شمېره</label>
                <input type="text" name="receipt_number" value="{{ old('receipt_number', $revenue->receipt_number) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('receipt_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">کټګوري</label>
                <input type="text" name="category" value="{{ old('category', $revenue->category) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('category') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">تفصیل/بیان <span class="text-red-500">*</span></label>
            <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>{{ old('description', $revenue->description) }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">یادښتونه</label>
            <textarea name="notes" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">{{ old('notes', $revenue->notes) }}</textarea>
            @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-clinic-600 text-white px-8 py-3 rounded-lg hover:bg-clinic-700 transition-colors duration-200">تازه کړئ</button>
            <a href="{{ route('revenues.show', $revenue) }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition-colors duration-200">لغو</a>
        </div>
    </form>
</div>
@endsection