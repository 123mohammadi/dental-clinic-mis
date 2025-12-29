@extends('layouts.app')

@section('title', 'د تعقیب تازه کول')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">د تعقیب تازه کول</h1>

    <form method="POST" action="{{ route('patient-engagement.follow-ups.update', $followUp) }}" class="bg-white shadow rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">علاج انتخاب کړئ <span class="text-red-500">*</span></label>
                <select name="treatment_id" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    @foreach($treatments as $treatment)
                        <option value="{{ $treatment->id }}" {{ old('treatment_id', $followUp->treatment_id) == $treatment->id ? 'selected' : '' }}>
                            {{ $treatment->patient->name }} - {{ $treatment->treatmentType->name ?? 'N/A' }} ({{ $treatment->treatment_date->format('Y-m-d') }})
                        </option>
                    @endforeach
                </select>
                @error('treatment_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تعقیب نېټه <span class="text-red-500">*</span></label>
                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $followUp->scheduled_at->format('Y-m-d\TH:i')) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                @error('scheduled_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تعقیب ډول <span class="text-red-500">*</span></label>
                <select name="follow_up_type" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="checkup" {{ old('follow_up_type', $followUp->follow_up_type) == 'checkup' ? 'selected' : '' }}>معاینه</option>
                    <option value="medication" {{ old('follow_up_type', $followUp->follow_up_type) == 'medication' ? 'selected' : '' }}>دوا</option>
                    <option value="hygiene" {{ old('follow_up_type', $followUp->follow_up_type) == 'hygiene' ? 'selected' : '' }}>پاکوالی</option>
                    <option value="other" {{ old('follow_up_type', $followUp->follow_up_type) == 'other' ? 'selected' : '' }}>نور</option>
                </select>
                @error('follow_up_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالت <span class="text-red-500">*</span></label>
                <select name="status" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="pending" {{ old('status', $followUp->status) == 'pending' ? 'selected' : '' }}>انتظار</option>
                    <option value="completed" {{ old('status', $followUp->status) == 'completed' ? 'selected' : '' }}>بشپړ</option>
                    <option value="cancelled" {{ old('status', $followUp->status) == 'cancelled' ? 'selected' : '' }}>لغوه</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">یادښتونه</label>
            <textarea name="notes" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="د تعقیب یادښتونه...">{{ old('notes', $followUp->notes) }}</textarea>
            @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700">تازه کړئ</button>
            <a href="{{ route('patient-engagement.follow-ups.show', $followUp) }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700">ښودل</a>
            <a href="{{ route('patient-engagement.follow-ups') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600">بیرته</a>
        </div>
    </form>
</div>
@endsection