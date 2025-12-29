@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">

    <div class="bg-white rounded-lg shadow-md p-6">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold text-gray-800">د ډاکټر نوې حاضری اضافه کړئ</h1>

            <a href="{{ route('doctor-attendances.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                بیرته
            </a>

        </div>

        <form method="POST" action="{{ route('doctor-attendances.store') }}" class="space-y-6">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Doctor Selection -->
                <div>
                    <label for="doctor_id" class="block text-sm font-medium text-gray-700">ډاکټر</label>
                    <select name="doctor_id" id="doctor_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                        <option value="">ډاکټر انتخاب کړئ</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->user->name }}</option>
                        @endforeach
                    </select>
                    @error('doctor_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date -->
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700">نیټه</label>
                    <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Shift -->
                <div>
                    <label for="shift" class="block text-sm font-medium text-gray-700">شفټ</label>
                    <select name="shift" id="shift" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                        <option value="">شفټ انتخاب کړئ</option>
                        <option value="morning" {{ old('shift') == 'morning' ? 'selected' : '' }}>سهار</option>
                        <option value="evening" {{ old('shift') == 'evening' ? 'selected' : '' }}>ماسپښین</option>
                        <option value="night" {{ old('shift') == 'night' ? 'selected' : '' }}>شپه</option>
                    </select>
                    @error('shift')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">حالت</label>
                    <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                        <option value="">حالت انتخاب کړئ</option>
                        <option value="present" {{ old('status') == 'present' ? 'selected' : '' }}>حاضر</option>
                        <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>غیرحاضر</option>
                        <option value="leave" {{ old('status') == 'leave' ? 'selected' : '' }}>رخصتي</option>
                        <option value="half_day" {{ old('status') == 'half_day' ? 'selected' : '' }}>نیمه ورځ</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Check In Time -->
                <div>
                    <label for="check_in" class="block text-sm font-medium text-gray-700">د ورود وخت</label>
                    <input type="time" name="check_in" id="check_in" value="{{ old('check_in') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @error('check_in')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Check Out Time -->
                <div>
                    <label for="check_out" class="block text-sm font-medium text-gray-700">د خروج وخت</label>
                    <input type="time" name="check_out" id="check_out" value="{{ old('check_out') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    @error('check_out')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700">یادښتونه</label>
                <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" placeholder="اختیاري یادښتونه">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    ذخیره کړئ
                </button>
            </div>

        </form>

    </div>

</div>

@endsection