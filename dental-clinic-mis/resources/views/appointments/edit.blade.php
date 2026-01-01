@extends('layouts.app')

@section('title', 'اپواینټمنټ ایډیټ کړئ')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-lg rounded-lg p-8 max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-center mb-8 text-indigo-700">اپواینټمنټ ایډیټ کړئ</h1>

        <form action="{{ route('appointments.update', $appointment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">مریض</label>
                    <select name="patient_id" class="w-full border rounded px-4 py-2" required>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ $appointment->patient_id == $patient->id ? 'selected' : '' }}>
                                {{ $patient->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">ډاکټر</label>
                    <select name="doctor_id" class="w-full border rounded px-4 py-2" required>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ $appointment->doctor_id == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">نیټه</label>
                    <input type="date" name="date" value="{{ $appointment->appointment_date }}" class="w-full border rounded px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">شروع وخت</label>
                    <input type="time" name="start_time" value="{{ $appointment->start_time }}" class="w-full border rounded px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">پای وخت</label>
                    <input type="time" name="end_time" value="{{ $appointment->end_time }}" class="w-full border rounded px-4 py-2" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">اپواینټمنټ ډول</label>
                    <select name="appointment_type" class="w-full border rounded px-4 py-2" required>
                        <option value="initial_examination" {{ $appointment->appointment_type == 'initial_examination' ? 'selected' : '' }}>نوی ویزیت</option>
                        <option value="treatment" {{ $appointment->appointment_type == 'treatment' ? 'selected' : '' }}>درملنه</option>
                        <option value="follow_up" {{ $appointment->appointment_type == 'follow_up' ? 'selected' : '' }}>فالو اپ</option>
                        <option value="emergency" {{ $appointment->appointment_type == 'emergency' ? 'selected' : '' }}>ایمرجنسي</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">درملنه ډول (اختیاري)</label>
                    <select name="treatment_type_id" class="w-full border rounded px-4 py-2">
                        <option value="">درملنه انتخاب کړئ</option>
                        @foreach($treatmentTypes as $type)
                            <option value="{{ $type->id }}" {{ $appointment->treatment_type_id == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">حالت</label>
                    <select name="status" class="w-full border rounded px-4 py-2" required>
                        <option value="scheduled" {{ $appointment->status == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="canceled" {{ $appointment->status == 'canceled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="no_show" {{ $appointment->status == 'no_show' ? 'selected' : '' }}>No Show</option>
                    </select>
                </div>
            </div>

            <div class="mb-6" id="cancel_reason_div" style="display: {{ $appointment->status == 'canceled' ? 'block' : 'none' }}">
                <label class="block text-gray-700 font-bold mb-2">د لغوه کولو دلیل</label>
                <textarea name="cancel_reason" class="w-full border rounded px-4 py-2" rows="3">{{ $appointment->cancel_reason }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">نوټس</label>
                <textarea name="notes" class="w-full border rounded px-4 py-2" rows="4">{{ $appointment->notes }}</textarea>
            </div>

            <div class="text-center">
                <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded hover:bg-green-700">
                    تازه کړئ
                </button>
                <a href="{{ route('appointments.index') }}" class="bg-gray-500 text-white px-8 py-3 rounded hover:bg-gray-600 mr-4">
                    لغوه کړئ
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelector('select[name="status"]').addEventListener('change', function() {
    const cancelReasonDiv = document.getElementById('cancel_reason_div');
    if (this.value === 'canceled') {
        cancelReasonDiv.style.display = 'block';
    } else {
        cancelReasonDiv.style.display = 'none';
    }
});
</script>
@endsection