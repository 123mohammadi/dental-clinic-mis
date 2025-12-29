@extends('layouts.app')

@section('title', 'نسخه تازه کړئ - ' . $patient->name)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold">نسخه تازه کړئ</h1>
            <p class="text-gray-600">مریض: {{ $patient->name }} (ID: {{ $patient->patient_id }})</p>
        </div>
        <a href="{{ route('patients.prescriptions.show', [$patient, $prescription]) }}"
           class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
            بیرته ښودل ته
        </a>
    </div>

    <form method="POST" action="{{ route('patients.prescriptions.update', [$patient, $prescription]) }}" class="bg-white shadow rounded-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ډاکټر <span class="text-red-500">*</span></label>
                <select name="doctor_id" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">انتخاب کړئ</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('doctor_id', $prescription->doctor_id) == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
                @error('doctor_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">درملنه (اختیاري)</label>
                <select name="treatment_id" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">انتخاب کړئ</option>
                    @foreach($treatments as $treatment)
                        <option value="{{ $treatment->id }}" {{ old('treatment_id', $prescription->treatment_id) == $treatment->id ? 'selected' : '' }}>
                            {{ $treatment->treatmentType->name ?? 'نامعلوم' }} - {{ $treatment->treatment_date->format('Y-m-d') }}
                        </option>
                    @endforeach
                </select>
                @error('treatment_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">د نسخې نیټه <span class="text-red-500">*</span></label>
                <input type="date" name="prescription_date" value="{{ old('prescription_date', $prescription->prescription_date->format('Y-m-d')) }}"
                       class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                @error('prescription_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">حالت</label>
                <select name="status" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="active" {{ old('status', $prescription->status) == 'active' ? 'selected' : '' }}>فعال</option>
                    <option value="archived" {{ old('status', $prescription->status) == 'archived' ? 'selected' : '' }}>آرشیف</option>
                    <option value="printed" {{ old('status', $prescription->status) == 'printed' ? 'selected' : '' }}>چاپ شوی</option>
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Medicines Section -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <label class="block text-sm font-medium text-gray-700">درمل <span class="text-red-500">*</span></label>
                <button type="button" id="add-medicine" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    درمل اضافه کړئ +
                </button>
            </div>

            <div id="medicines-container">
                @foreach(old('medications', $prescription->medications) as $index => $medicine)
                    <div class="medicine-row bg-gray-50 p-4 rounded-lg mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">د درمل نوم <span class="text-red-500">*</span></label>
                                <input type="text" name="medications[{{ $index }}][name]" value="{{ $medicine['name'] }}"
                                       class="w-full border rounded px-3 py-2" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">مقدار <span class="text-red-500">*</span></label>
                                <input type="text" name="medications[{{ $index }}][dosage]" value="{{ $medicine['dosage'] }}"
                                       class="w-full border rounded px-3 py-2" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">د اخیستلو طریقه <span class="text-red-500">*</span></label>
                                <select name="medications[{{ $index }}][frequency]" class="w-full border rounded px-3 py-2" required>
                                    <option value="">انتخاب کړئ</option>
                                    <option value="once daily" {{ $medicine['frequency'] == 'once daily' ? 'selected' : '' }}>یوه ځل په ورځ</option>
                                    <option value="twice daily" {{ $medicine['frequency'] == 'twice daily' ? 'selected' : '' }}>دو ځلې په ورځ</option>
                                    <option value="three times daily" {{ $medicine['frequency'] == 'three times daily' ? 'selected' : '' }}>درې ځلې په ورځ</option>
                                    <option value="four times daily" {{ $medicine['frequency'] == 'four times daily' ? 'selected' : '' }}>څلور ځلې په ورځ</option>
                                    <option value="as needed" {{ $medicine['frequency'] == 'as needed' ? 'selected' : '' }}>لازم په وخت</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">د ورځو شمیر <span class="text-red-500">*</span></label>
                                <input type="number" name="medications[{{ $index }}][duration]" value="{{ $medicine['duration'] }}"
                                       class="w-full border rounded px-3 py-2" min="1" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">اضافي لارښوونې</label>
                            <textarea name="medications[{{ $index }}][instructions]" rows="2"
                                      class="w-full border rounded px-3 py-2">{{ $medicine['instructions'] ?? '' }}</textarea>
                        </div>
                        <button type="button" class="remove-medicine bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            حذف کړئ
                        </button>
                    </div>
                @endforeach
            </div>
            @error('medications') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">اضافي لارښوونې</label>
            <textarea name="notes" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('notes', $prescription->notes) }}</textarea>
            @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700">
                تازه کړئ
            </button>
            <a href="{{ route('patients.prescriptions.show', [$patient, $prescription]) }}"
               class="bg-gray-500 text-white px-8 py-3 rounded-lg hover:bg-gray-600">
                بیرته
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let medicineIndex = {{ count(old('medications', $prescription->medications)) }};

    function addMedicineRow(medicine = null) {
        const container = document.getElementById('medicines-container');
        const row = document.createElement('div');
        row.className = 'medicine-row bg-gray-50 p-4 rounded-lg mb-4';
        row.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">د درمل نوم <span class="text-red-500">*</span></label>
                    <input type="text" name="medications[${medicineIndex}][name]" value="${medicine?.name || ''}"
                           class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">مقدار <span class="text-red-500">*</span></label>
                    <input type="text" name="medications[${medicineIndex}][dosage]" value="${medicine?.dosage || ''}"
                           class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">د اخیستلو طریقه <span class="text-red-500">*</span></label>
                    <select name="medications[${medicineIndex}][frequency]" class="w-full border rounded px-3 py-2" required>
                        <option value="">انتخاب کړئ</option>
                        <option value="once daily" ${medicine?.frequency === 'once daily' ? 'selected' : ''}>یوه ځل په ورځ</option>
                        <option value="twice daily" ${medicine?.frequency === 'twice daily' ? 'selected' : ''}>دو ځلې په ورځ</option>
                        <option value="three times daily" ${medicine?.frequency === 'three times daily' ? 'selected' : ''}>درې ځلې په ورځ</option>
                        <option value="four times daily" ${medicine?.frequency === 'four times daily' ? 'selected' : ''}>څلور ځلې په ورځ</option>
                        <option value="as needed" ${medicine?.frequency === 'as needed' ? 'selected' : ''}>لازم په وخت</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">د ورځو شمیر <span class="text-red-500">*</span></label>
                    <input type="number" name="medications[${medicineIndex}][duration]" value="${medicine?.duration || ''}"
                           class="w-full border rounded px-3 py-2" min="1" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">اضافي لارښوونې</label>
                <textarea name="medications[${medicineIndex}][instructions]" rows="2"
                          class="w-full border rounded px-3 py-2">${medicine?.instructions || ''}</textarea>
            </div>
            <button type="button" class="remove-medicine bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                حذف کړئ
            </button>
        `;
        container.appendChild(row);
        medicineIndex++;
    }

    document.getElementById('add-medicine').addEventListener('click', function() {
        addMedicineRow();
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-medicine')) {
            e.target.closest('.medicine-row').remove();
        }
    });
});
</script>
@endsection