@extends('layouts.app')

@section('title', 'د روغتیا پیغام تازه کول')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">د روغتیا پیغام تازه کول</h1>

    <form method="POST" action="{{ route('patient-engagement.health-messages.update', $message) }}" class="bg-white shadow rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">مریض انتخاب کړئ <span class="text-red-500">*</span></label>
                <select name="patient_id" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id', $message->patient_id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} - {{ $patient->phone }}
                        </option>
                    @endforeach
                </select>
                @error('patient_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د پیغام ډول <span class="text-red-500">*</span></label>
                <select name="message_type" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="reminder" {{ old('message_type', $message->message_type) == 'reminder' ? 'selected' : '' }}>یادونه</option>
                    <option value="follow_up" {{ old('message_type', $message->message_type) == 'follow_up' ? 'selected' : '' }}>تعقیب</option>
                    <option value="health_tip" {{ old('message_type', $message->message_type) == 'health_tip' ? 'selected' : '' }}>روغتیا ګټورې خبرې</option>
                    <option value="promotion" {{ old('message_type', $message->message_type) == 'promotion' ? 'selected' : '' }}>تبلیغات</option>
                </select>
                @error('message_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">موضوع <span class="text-red-500">*</span></label>
                <input type="text" name="subject" value="{{ old('subject', $message->subject) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required placeholder="د پیغام موضوع">
                @error('subject') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالت</label>
                <select name="status" class="w-full border rounded-lg px-4 py-2">
                    <option value="draft" {{ old('status', $message->status == 'pending' ? 'draft' : $message->status) == 'draft' ? 'selected' : '' }}>مسوده</option>
                    <option value="scheduled" {{ old('status', $message->status) == 'scheduled' ? 'selected' : '' }}>مهالویش</option>
                    <option value="sent" {{ old('status', $message->status) == 'sent' ? 'selected' : '' }}>ارسالیز</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">پیغام <span class="text-red-500">*</span></label>
            <textarea name="message_content" rows="6" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="د پیغام متن..." required>{{ old('message_content', $message->message) }}</textarea>
            @error('message_content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">د ارسالیز نېټه (اختیاري)</label>
            <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $message->sent_at ? $message->sent_at->format('Y-m-d\TH:i') : '') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            <p class="text-sm text-gray-500 mt-1">که خالی پریږدئ، پیغام به سمدلاسه ارسالیز شي</p>
            @error('scheduled_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700">تازه کړئ</button>
            <a href="{{ route('patient-engagement.health-messages.show', $message) }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700">ښودل</a>
            <a href="{{ route('patient-engagement.health-messages') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600">بیرته</a>
        </div>
    </form>
</div>
@endsection