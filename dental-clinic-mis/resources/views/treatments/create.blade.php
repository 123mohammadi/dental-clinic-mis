@extends('layouts.app')

@section('title', __('treatments.new_treatment'))

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-lg rounded-lg p-8 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-center mb-8 text-indigo-700">
            {{ __('treatments.new_treatment_for', ['patient' => $patient->name]) }}
        </h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('treatments.store', $patient) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">{{ __('treatments.procedure_type') }} <span class="text-red-500">*</span></label>
                    <select name="treatment_type_id" class="w-full border rounded px-4 py-2 @error('treatment_type_id') border-red-500 @enderror" required>
                        <option value="">{{ __('treatments.select_procedure') }}</option>
                        @foreach($treatmentTypes as $type)
                            <option value="{{ $type->id }}" {{ old('treatment_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('treatment_type_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">نوع پروسیجر <span class="text-red-500">*</span></label>
                    <select name="procedure_type" class="w-full border rounded px-4 py-2 @error('procedure_type') border-red-500 @enderror" required>
                        <option value="">انتخاب کړئ</option>
                        <option value="cleaning" {{ old('procedure_type') == 'cleaning' ? 'selected' : '' }}>تمیزکاری</option>
                        <option value="filling" {{ old('procedure_type') == 'filling' ? 'selected' : '' }}>برکاری</option>
                        <option value="extraction" {{ old('procedure_type') == 'extraction' ? 'selected' : '' }}>وښکول</option>
                        <option value="root_canal" {{ old('procedure_type') == 'root_canal' ? 'selected' : '' }}>ریشه پاکول</option>
                        <option value="orthodontics" {{ old('procedure_type') == 'orthodontics' ? 'selected' : '' }}>ارتودانټکس</option>
                        <option value="custom" {{ old('procedure_type') == 'custom' ? 'selected' : '' }}>دودیز</option>
                    </select>
                    @error('procedure_type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">{{ __('treatments.appointment_optional') }}</label>
                    <select name="appointment_id" class="w-full border rounded px-4 py-2">
                        <option value="">{{ __('treatments.no_appointment') }}</option>
                        @foreach($appointments as $app)
                            <option value="{{ $app->id }}" {{ old('appointment_id') == $app->id ? 'selected' : '' }}>
                                {{ $app->appointment_date }} - {{ $app->start_time }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">حالت <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full border rounded px-4 py-2 @error('status') border-red-500 @enderror" required>
                        <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>پاتې</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>بشپړ</option>
                        <option value="follow_up" {{ old('status') == 'follow_up' ? 'selected' : '' }}>فالو اپ</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">{{ __('treatments.medications') }}</label>
                    <textarea name="medications" class="w-full border rounded px-4 py-2" rows="3">{{ old('medications') }}</textarea>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">{{ __('treatments.follow_up_date') }}</label>
                    <input type="date" name="follow_up_date" value="{{ old('follow_up_date') }}" class="w-full border rounded px-4 py-2" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">لګښت (AFN)</label>
                    <input type="number" name="cost" value="{{ old('cost') }}" class="w-full border rounded px-4 py-2" step="0.01" min="0">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">{{ __('treatments.notes') }}</label>
                <textarea name="notes" class="w-full border rounded px-4 py-2" rows="5">{{ old('notes') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">{{ __('treatments.images') }}</label>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full border rounded px-4 py-2">
                <p class="text-sm text-gray-500 mt-1">{{ __('treatments.upload_multiple_images') }}</p>
                @error('images')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded hover:bg-green-700 font-medium">
                    {{ __('treatments.save') }}
                </button>
                <a href="{{ route('patients.show', $patient) }}" class="bg-gray-500 text-white px-8 py-3 rounded hover:bg-gray-600 ml-4 font-medium">
                    {{ __('treatments.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection