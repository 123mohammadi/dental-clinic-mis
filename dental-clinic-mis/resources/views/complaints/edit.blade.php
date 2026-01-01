@extends('layouts.app')

@section('title', 'شکایت سمول')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">شکایت سمول</h1>

    <form method="POST" action="{{ route('complaints.update', $complaint) }}" class="bg-white shadow rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د ناروغ انتخاب <span class="text-red-500">*</span></label>
                <select name="patient_id" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                    <option value="">انتخاب کړئ</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id', $complaint->patient_id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->patient_id }} - {{ $patient->name }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د شکایت نیټه <span class="text-red-500">*</span></label>
                <input type="date" name="complaint_date" value="{{ old('complaint_date', $complaint->complaint_date->format('Y-m-d')) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                @error('complaint_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د شکایت ډول <span class="text-red-500">*</span></label>
                <select name="complaint_type" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="service" {{ old('complaint_type', $complaint->complaint_type) == 'service' ? 'selected' : '' }}>خدمات</option>
                    <option value="staff" {{ old('complaint_type', $complaint->complaint_type) == 'staff' ? 'selected' : '' }}>کارکوونکي</option>
                    <option value="facility" {{ old('complaint_type', $complaint->complaint_type) == 'facility' ? 'selected' : '' }}>تاسیسات</option>
                    <option value="billing" {{ old('complaint_type', $complaint->complaint_type) == 'billing' ? 'selected' : '' }}>بیلینګ</option>
                    <option value="other" {{ old('complaint_type', $complaint->complaint_type) == 'other' ? 'selected' : '' }}>بل</option>
                </select>
                @error('complaint_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د اخیستونکي نوم <span class="text-red-500">*</span></label>
                <input type="text" name="reported_by" value="{{ old('reported_by', $complaint->reported_by) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                @error('reported_by') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">تفصیل <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>{{ old('description', $complaint->description) }}</textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالت <span class="text-red-500">*</span></label>
                <select name="status" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                    <option value="open" {{ old('status', $complaint->status) == 'open' ? 'selected' : '' }}>خلاص</option>
                    <option value="investigating" {{ old('status', $complaint->status) == 'investigating' ? 'selected' : '' }}>تحقیق کې</option>
                    <option value="resolved" {{ old('status', $complaint->status) == 'resolved' ? 'selected' : '' }}>حل شوی</option>
                    <option value="closed" {{ old('status', $complaint->status) == 'closed' ? 'selected' : '' }}>تړل شوی</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د حل نیټه</label>
                <input type="date" name="resolution_date" value="{{ old('resolution_date', $complaint->resolution_date ? $complaint->resolution_date->format('Y-m-d') : '') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('resolution_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">د حل تفصیل</label>
                <textarea name="resolution" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">{{ old('resolution', $complaint->resolution) }}</textarea>
                @error('resolution') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Follow-up یادښتونه</label>
                <textarea name="notes" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">{{ old('notes', $complaint->notes) }}</textarea>
                @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-clinic-600 text-white px-8 py-3 rounded-lg hover:bg-clinic-700 transition-colors duration-200">تازه کړئ</button>
            <a href="{{ route('complaints.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition-colors duration-200">بیرته</a>
        </div>
    </form>
</div>
@endsection