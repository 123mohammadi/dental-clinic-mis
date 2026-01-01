@extends('layouts.app')

@section('title', 'مارکیټینګ کمپاین سمول')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">مارکیټینګ کمپاین سمول</h1>

    <form method="POST" action="{{ route('marketing-campaigns.update', $campaign) }}" class="bg-white shadow rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">کمپاین نوم <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $campaign->name) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ډول <span class="text-red-500">*</span></label>
                <select name="type" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                    <option value="">انتخاب کړئ</option>
                    <option value="sms" {{ old('type', $campaign->type) == 'sms' ? 'selected' : '' }}>SMS</option>
                    <option value="social_media" {{ old('type', $campaign->type) == 'social_media' ? 'selected' : '' }}>ټولنیزې رسنۍ</option>
                    <option value="flyer" {{ old('type', $campaign->type) == 'flyer' ? 'selected' : '' }}>فلاير</option>
                    <option value="email" {{ old('type', $campaign->type) == 'email' ? 'selected' : '' }}>ایمیل</option>
                    <option value="other" {{ old('type', $campaign->type) == 'other' ? 'selected' : '' }}>بل</option>
                </select>
                @error('type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د پیل نیټه <span class="text-red-500">*</span></label>
                <input type="date" name="start_date" value="{{ old('start_date', $campaign->start_date->format('Y-m-d')) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>
                @error('start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د پای نیټه</label>
                <input type="date" name="end_date" value="{{ old('end_date', $campaign->end_date ? $campaign->end_date->format('Y-m-d') : '') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">بودجه (AFN)</label>
                <input type="number" name="budget" value="{{ old('budget', $campaign->budget) }}" step="0.01" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('budget') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">لګښت (AFN)</label>
                <input type="number" name="actual_cost" value="{{ old('actual_cost', $campaign->actual_cost) }}" step="0.01" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('actual_cost') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د هدفمندو خلکو شمېر</label>
                <input type="number" name="target_audience" value="{{ old('target_audience', $campaign->target_audience) }}" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('target_audience') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">رسیدنې شمېر</label>
                <input type="number" name="reach" value="{{ old('reach', $campaign->reach) }}" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('reach') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د ځوابونو شمېر</label>
                <input type="number" name="responses" value="{{ old('responses', $campaign->responses) }}" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('responses') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تبدیلو شمېر</label>
                <input type="number" name="conversions" value="{{ old('conversions', $campaign->conversions) }}" min="0" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">
                @error('conversions') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">تفصیل <span class="text-red-500">*</span></label>
            <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500" required>{{ old('description', $campaign->description) }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">پایلې</label>
            <textarea name="results" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">{{ old('results', $campaign->results) }}</textarea>
            @error('results') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">یادښتونه</label>
            <textarea name="notes" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-clinic-500 focus:border-clinic-500">{{ old('notes', $campaign->notes) }}</textarea>
            @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-clinic-600 text-white px-8 py-3 rounded-lg hover:bg-clinic-700 transition-colors duration-200">تازه کړئ</button>
            <a href="{{ route('marketing-campaigns.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600 transition-colors duration-200">بیرته</a>
        </div>
    </form>
</div>
@endsection