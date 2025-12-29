@extends('layouts.app')

@section('title', 'ټریټمنټ ایډیټ کړئ')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-center mb-8 text-indigo-700">
        ټریټمنټ ایډیټ کړئ – {{ $treatment->patient->name }}
    </h1>

    <form action="{{ route('treatments.update', $treatment) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <!-- هماغه فیلډونه لکه create، خو value سره -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-gray-700 font-bold mb-2">پروسیجر ډول</label>
                <select name="treatment_type_id" class="w-full border rounded px-4 py-2" required>
                    @foreach($treatmentTypes as $type)
                        <option value="{{ $type->id }}" {{ $treatment->treatment_type_id == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Follow-up نیټه</label>
                <input type="date" name="follow_up_date" value="{{ $treatment->follow_up_date }}" class="w-full border rounded px-4 py-2">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">درمل</label>
            <textarea name="medications" class="w-full border rounded px-4 py-2" rows="3">{{ $treatment->medications }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">نوټس</label>
            <textarea name="notes" class="w-full border rounded px-4 py-2" rows="5">{{ $treatment->notes }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">نوي عکسونه اضافه کړئ</label>
            <input type="file" name="images[]" multiple accept="image/*" class="w-full border rounded px-4 py-2">
        </div>

        <div class="text-center">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded hover:bg-green-700">
                تازه کړئ
            </button>
        </div>
    </form>
</div>
@endsection