@extends('layouts.app')

@section('title', 'نوی مریض اضافه کړئ')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">نوی مریض اضافه کړئ</h1>

    <form method="POST" action="{{ route('patients.store') }}" enctype="multipart/form-data" class="bg-white shadow rounded-lg p-8">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">نوم <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د پلار نوم</label>
                <input type="text" name="father_name" value="{{ old('father_name') }}" class="w-full border rounded-lg px-4 py-2">
                @error('father_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د زېږون نېټه</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="w-full border rounded-lg px-4 py-2">
                @error('date_of_birth') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">تابعیت</label>
                <input type="text" name="nationality" value="{{ old('nationality') }}" placeholder="افغان" class="w-full border rounded-lg px-4 py-2">
                @error('nationality') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ایمیل <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded-lg px-4 py-2" required>
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">فون <span class="text-red-500">*</span></label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border rounded-lg px-4 py-2" required>
                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">بدیل فون</label>
                <input type="text" name="alt_phone" value="{{ old('alt_phone') }}" class="w-full border rounded-lg px-4 py-2">
                @error('alt_phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د تذکره/پاسپورټ شمېره</label>
                <input type="text" name="id_number" value="{{ old('id_number') }}" class="w-full border rounded-lg px-4 py-2">
                @error('id_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د فایل شمېره</label>
                <input type="text" name="file_number" value="{{ old('file_number') }}" class="w-full border rounded-lg px-4 py-2">
                @error('file_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د بیړني تماس فون</label>
                <input type="text" name="emergency_phone" value="{{ old('emergency_phone') }}" class="w-full border rounded-lg px-4 py-2">
                @error('emergency_phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د WhatsApp شمېره</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="+93701234567" class="w-full border rounded-lg px-4 py-2">
                @error('whatsapp_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">جنس</label>
                <select name="gender" class="w-full border rounded-lg px-4 py-2">
                    <option value="">انتخاب کړئ</option>
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>نارینه</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>ښځینه</option>
                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>نور</option>
                </select>
                @error('gender') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د وینې ګروپ</label>
                <select name="blood_type" class="w-full border rounded-lg px-4 py-2">
                    <option value="">انتخاب کړئ</option>
                    <option value="A+" {{ old('blood_type') == 'A+' ? 'selected' : '' }}>A+</option>
                    <option value="A-" {{ old('blood_type') == 'A-' ? 'selected' : '' }}>A-</option>
                    <option value="B+" {{ old('blood_type') == 'B+' ? 'selected' : '' }}>B+</option>
                    <option value="B-" {{ old('blood_type') == 'B-' ? 'selected' : '' }}>B-</option>
                    <option value="O+" {{ old('blood_type') == 'O+' ? 'selected' : '' }}>O+</option>
                    <option value="O-" {{ old('blood_type') == 'O-' ? 'selected' : '' }}>O-</option>
                    <option value="AB+" {{ old('blood_type') == 'AB+' ? 'selected' : '' }}>AB+</option>
                    <option value="AB-" {{ old('blood_type') == 'AB-' ? 'selected' : '' }}>AB-</option>
                </select>
                @error('blood_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د بیړني تماس شخص</label>
                <input type="text" name="emergency_contact" value="{{ old('emergency_contact') }}" class="w-full border rounded-lg px-4 py-2">
                @error('emergency_contact') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">پته</label>
            <textarea name="address" rows="3" class="w-full border rounded-lg px-4 py-2">{{ old('address') }}</textarea>
            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ولایت</label>
                <input type="text" name="province" value="{{ old('province') }}" class="w-full border rounded-lg px-4 py-2">
                @error('province') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ښار</label>
                <input type="text" name="city" value="{{ old('city') }}" class="w-full border rounded-lg px-4 py-2">
                @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ناحیه</label>
                <input type="text" name="district" value="{{ old('district') }}" class="w-full border rounded-lg px-4 py-2">
                @error('district') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">د دېنټل تاریخچه</label>
            <textarea name="dental_history" rows="4" class="w-full border rounded-lg px-4 py-2">{{ old('dental_history') }}</textarea>
            @error('dental_history') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">الرجي</label>
            <textarea name="allergies" rows="3" class="w-full border rounded-lg px-4 py-2">{{ old('allergies') }}</textarea>
            @error('allergies') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">مزمن ناروغۍ</label>
            <textarea name="chronic_diseases" rows="3" class="w-full border rounded-lg px-4 py-2" placeholder="مثال: diabetes، high blood pressure">{{ old('chronic_diseases') }}</textarea>
            @error('chronic_diseases') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- EHR Section -->
        <div class="mt-8 border-t pt-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">طبي معلومات (EHR)</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">د بیړني تماس اړیکه</label>
                    <input type="text" name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship') }}" placeholder="پلار، مور، ورور" class="w-full border rounded-lg px-4 py-2">
                    @error('emergency_contact_relationship') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">د بیړني تماس پته</label>
                    <input type="text" name="emergency_contact_address" value="{{ old('emergency_contact_address') }}" class="w-full border rounded-lg px-4 py-2">
                    @error('emergency_contact_address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">اوسنی درمل (Medications)</label>
                <textarea name="current_medications" rows="3" class="w-full border rounded-lg px-4 py-2" placeholder="هر درمل په جلا کرښه ولېکئ&#10;مثال:&#10;Metformin 500mg&#10;Aspirin 100mg&#10;Lisinopril 10mg">{{ old('current_medications') }}</textarea>
                @error('current_medications') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">طبي شرایط</label>
                <textarea name="medical_conditions" rows="3" class="w-full border rounded-lg px-4 py-2" placeholder="هر شرط په جلا کرښه ولېکئ&#10;مثال:&#10;Hypertension&#10;Diabetes Type 2&#10;Asthma">{{ old('medical_conditions') }}</textarea>
                @error('medical_conditions') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">د درملنې یادښتونه</label>
                <textarea name="treatment_notes" rows="4" class="w-full border rounded-lg px-4 py-2" placeholder="د پخوانیو درملنو او مهمو یادښتونو معلومات">{{ old('treatment_notes') }}</textarea>
                @error('treatment_notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">د درملنې پلان</label>
                <textarea name="treatment_plan" rows="4" class="w-full border rounded-lg px-4 py-2" placeholder="د راتلونکو درملنو پلان او اهداف">{{ old('treatment_plan') }}</textarea>
                @error('treatment_plan') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">د کورنۍ طبي تاریخ</label>
                <textarea name="family_medical_history" rows="4" class="w-full border rounded-lg px-4 py-2" placeholder="د کورنۍ غړو طبي شرایط او ناروغۍ">{{ old('family_medical_history') }}</textarea>
                @error('family_medical_history') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">بیمه معلومات</label>
                <textarea name="insurance_info" rows="4" class="w-full border rounded-lg px-4 py-2" placeholder="د بیمه شرکت نوم، پالیسي شمېره، د اعتبار موده">{{ old('insurance_info') }}</textarea>
                @error('insurance_info') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">د ګاډو عکسونه</label>
                <input type="file" name="dental_photos[]" accept="image/*" multiple class="w-full">
                <p class="text-sm text-gray-500 mt-1">د ګاډو عکسونه اپلوډ کړئ (jpg, png, jpeg)</p>
                @error('dental_photos') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">X-Ray ریکارډ</label>
                <input type="file" name="xray_records[]" accept="image/*,.pdf" multiple class="w-full">
                <p class="text-sm text-gray-500 mt-1">X-Ray عکسونه او ریکارډ اپلوډ کړئ (jpg, png, pdf)</p>
                @error('xray_records') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">پروفایل عکس</label>
            <input type="file" name="profile_photo" accept="image/*" class="w-full">
            @error('profile_photo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">د مریض اسناد (اختیاري)</label>
            <input type="file" name="documents[]" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" multiple class="w-full">
            <p class="text-sm text-gray-500 mt-1">د X-ray عکسونه، نسخې، راپورونه او نور اسناد اپلوډ کړئ</p>
            @error('documents') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700">ذخیره کړئ</button>
            <a href="{{ route('patients.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600">بیرته</a>
        </div>
    </form>
</div>
@endsection