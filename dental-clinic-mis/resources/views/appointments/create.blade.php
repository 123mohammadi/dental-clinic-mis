@extends('layouts.app')

@section('title', 'نوی اپواینټمنټ')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">نوی اپواینټمنټ بک کړئ</h1>

    <form method="POST" action="{{ route('appointments.store') }}" class="bg-white shadow rounded-lg p-8">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block font-medium mb-2">مریض</label>
                <select name="patient_id" class="w-full border rounded-lg px-4 py-2" required>
                    <option value="">مریض انتخاب کړئ</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} ({{ $patient->phone }})
                        </option>
                    @endforeach
                </select>
                @error('patient_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">ډاکټر</label>
                <select name="doctor_id" class="w-full border rounded-lg px-4 py-2" required>
                    <option value="">ډاکټر انتخاب کړئ</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">نیټه</label>
                <input type="date" name="date" value="{{ old('date') }}" class="w-full border rounded-lg px-4 py-2" required>
                @error('date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">شروع وخت</label>
                <input type="time" name="start_time" value="{{ old('start_time') }}" class="w-full border rounded-lg px-4 py-2" required>
                @error('start_time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">پای وخت</label>
                <input type="time" name="end_time" value="{{ old('end_time') }}" class="w-full border rounded-lg px-4 py-2" required>
                @error('end_time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">اپواینټمنټ ډول</label>
                <select name="appointment_type" class="w-full border rounded-lg px-4 py-2" required>
                    <option value="">ډول انتخاب کړئ</option>
                    <option value="initial_examination" {{ old('appointment_type') == 'initial_examination' ? 'selected' : '' }}>نوی ویزیت</option>
                    <option value="treatment" {{ old('appointment_type') == 'treatment' ? 'selected' : '' }}>درملنه</option>
                    <option value="follow_up" {{ old('appointment_type') == 'follow_up' ? 'selected' : '' }}>فالو اپ</option>
                    <option value="emergency" {{ old('appointment_type') == 'emergency' ? 'selected' : '' }}>ایمرجنسي</option>
                </select>
                @error('appointment_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">درملنه ډول (اختیاري)</label>
                <select name="treatment_type_id" class="w-full border rounded-lg px-4 py-2">
                    <option value="">درملنه انتخاب کړئ</option>
                    @foreach($treatmentTypes as $type)
                        <option value="{{ $type->id }}" {{ old('treatment_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('treatment_type_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block font-medium mb-2">نوټس</label>
            <textarea name="notes" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('notes') }}</textarea>
            @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700">بک کړئ</button>
            <a href="{{ route('appointments.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600">بیرته</a>
        </div>
    </form>
</div>
@endsection