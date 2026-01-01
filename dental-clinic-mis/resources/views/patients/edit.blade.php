@extends('layouts.app')

@section('title', 'د مریض تازه کول')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">د مریض معلومات تازه کړئ: <?php echo e($patient->name); ?></h1>

    <form method="POST" action="{{ route('patients.update', $patient) }}" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-8">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">نوم <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $patient->name) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د پلار نوم</label>
                <input type="text" name="father_name" value="{{ old('father_name', $patient->father_name) }}" class="w-full border rounded-lg px-4 py-2">
                @error('father_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د زېږون نېټه</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth ? $patient->date_of_birth->format('Y-m-d') : '') }}" class="w-full border rounded-lg px-4 py-2">
                @error('date_of_birth') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">تابعیت</label>
                <input type="text" name="nationality" value="{{ old('nationality', $patient->nationality) }}" placeholder="افغان" class="w-full border rounded-lg px-4 py-2">
                @error('nationality') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ایمیل <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $patient->email) }}" class="w-full border rounded-lg px-4 py-2" required>
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">فون <span class="text-red-500">*</span></label>
                <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}" class="w-full border rounded-lg px-4 py-2" required>
                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">بدیل فون</label>
                <input type="text" name="alt_phone" value="{{ old('alt_phone', $patient->alt_phone) }}" class="w-full border rounded-lg px-4 py-2">
                @error('alt_phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تذکره/پاسپورټ شمېره</label>
                <input type="text" name="id_number" value="{{ old('id_number', $patient->id_number) }}" class="w-full border rounded-lg px-4 py-2">
                @error('id_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د فایل شمېره</label>
                <input type="text" name="file_number" value="{{ old('file_number', $patient->file_number) }}" class="w-full border rounded-lg px-4 py-2">
                @error('file_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د بیړني تماس فون</label>
                <input type="text" name="emergency_phone" value="{{ old('emergency_phone', $patient->emergency_phone) }}" class="w-full border rounded-lg px-4 py-2">
                @error('emergency_phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">جنس</label>
                <select name="gender" class="w-full border rounded-lg px-4 py-2">
                    <option value="">انتخاب کړئ</option>
                    <option value="male" {{ old('gender', $patient->gender) == 'male' ? 'selected' : '' }}>نارینه</option>
                    <option value="female" {{ old('gender', $patient->gender) == 'female' ? 'selected' : '' }}>ښځینه</option>
                    <option value="other" {{ old('gender', $patient->gender) == 'other' ? 'selected' : '' }}>نور</option>
                </select>
                @error('gender') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د وینې ګروپ</label>
                <select name="blood_type" class="w-full border rounded-lg px-4 py-2">
                    <option value="">انتخاب کړئ</option>
                    <option value="A+" {{ old('blood_type', $patient->blood_type) == 'A+' ? 'selected' : '' }}>A+</option>
                    <option value="A-" {{ old('blood_type', $patient->blood_type) == 'A-' ? 'selected' : '' }}>A-</option>
                    <option value="B+" {{ old('blood_type', $patient->blood_type) == 'B+' ? 'selected' : '' }}>B+</option>
                    <option value="B-" {{ old('blood_type', $patient->blood_type) == 'B-' ? 'selected' : '' }}>B-</option>
                    <option value="O+" {{ old('blood_type', $patient->blood_type) == 'O+' ? 'selected' : '' }}>O+</option>
                    <option value="O-" {{ old('blood_type', $patient->blood_type) == 'O-' ? 'selected' : '' }}>O-</option>
                    <option value="AB+" {{ old('blood_type', $patient->blood_type) == 'AB+' ? 'selected' : '' }}>AB+</option>
                    <option value="AB-" {{ old('blood_type', $patient->blood_type) == 'AB-' ? 'selected' : '' }}>AB-</option>
                </select>
                @error('blood_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د بیړني تماس شخص</label>
                <input type="text" name="emergency_contact" value="{{ old('emergency_contact', $patient->emergency_contact) }}" class="w-full border rounded-lg px-4 py-2">
                @error('emergency_contact') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالت</label>
                <select name="status" class="w-full border rounded-lg px-4 py-2">
                    <option value="active" {{ old('status', $patient->status) == 'active' ? 'selected' : '' }}>فعال</option>
                    <option value="inactive" {{ old('status', $patient->status) == 'inactive' ? 'selected' : '' }}>غیر فعال</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">پته</label>
            <textarea name="address" rows="3" class="w-full border rounded-lg px-4 py-2">{{ old('address', $patient->address) }}</textarea>
            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ولایت</label>
                <input type="text" name="province" value="{{ old('province', $patient->province) }}" class="w-full border rounded-lg px-4 py-2">
                @error('province') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ښار</label>
                <input type="text" name="city" value="{{ old('city', $patient->city) }}" class="w-full border rounded-lg px-4 py-2">
                @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ناحیه</label>
                <input type="text" name="district" value="{{ old('district', $patient->district) }}" class="w-full border rounded-lg px-4 py-2">
                @error('district') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">د دېنټل تاریخچه</label>
            <textarea name="dental_history" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('dental_history', $patient->dental_history) }}</textarea>
            @error('dental_history') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">الرجي</label>
            <textarea name="allergies" rows="3" class="w-full border rounded-lg px-4 py-2">{{ old('allergies', $patient->allergies) }}</textarea>
            @error('allergies') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">مزمن ناروغۍ</label>
            <textarea name="chronic_diseases" rows="3" class="w-full border rounded-lg px-4 py-2" placeholder="مثال: diabetes، high blood pressure">{{ old('chronic_diseases', $patient->chronic_diseases) }}</textarea>
            @error('chronic_diseases') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">د کورنۍ طبي تاریخ</label>
            <textarea name="family_medical_history" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('family_medical_history', $patient->family_medical_history) }}</textarea>
            @error('family_medical_history') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">بیمه معلومات</label>
            <textarea name="insurance_info" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('insurance_info', $patient->insurance_info) }}</textarea>
            @error('insurance_info') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">پروفایل عکس</label>
            <input type="file" name="profile_photo" accept="image/*" class="w-full">
            @if($patient->profile_photo)
                <p class="mt-2 text-sm text-gray-600">اوسنی عکس: <img src="{{ asset('storage/' . $patient->profile_photo) }}" class="h-16 w-16 rounded-full object-cover inline-block ml-2"></p>
            @endif
            @error('profile_photo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">د مریض اسناد (اختیاري)</label>
            <input type="file" name="documents[]" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" multiple class="w-full">
            <p class="text-sm text-gray-500 mt-1">د X-ray عکسونه، نسخې، راپورونه او نور اسناد اپلوډ کړئ</p>
            @if($patient->documents)
                <div class="mt-2">
                    <p class="text-sm font-medium text-gray-700">اوسني اسناد:</p>
                    <ul class="text-sm text-gray-600">
                        @foreach($patient->documents as $doc)
                            <li><a href="{{ asset('storage/' . $doc['path']) }}" target="_blank" class="text-blue-600 hover:underline">{{ $doc['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @error('documents') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700">تازه کړئ</button>
            <a href="{{ route('patients.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600">بیرته</a>
        </div>
    </form>
</div>
@endsection