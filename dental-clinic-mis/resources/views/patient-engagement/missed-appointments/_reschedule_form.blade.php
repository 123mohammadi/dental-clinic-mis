@props(['appointment' => null])

<form id="rescheduleForm" method="POST" action="{{ route('patient-engagement.missed-appointments.reschedule') }}" class="space-y-4">
    @csrf

    <input type="hidden" id="appointment_id" name="appointment_id" value="{{ $appointment ? $appointment->id : '' }}">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">نوی نېټه او وخت <span class="text-red-500">*</span></label>
        <input type="datetime-local" name="new_appointment_date" value="{{ old('new_appointment_date') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        @error('new_appointment_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">یادښتونه</label>
        <textarea name="notes" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="د بیاکړۍ علت...">{{ old('notes') }}</textarea>
        @error('notes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
    </div>

    <div class="flex gap-4 pt-4">
        <button type="submit" class="flex-1 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">بیاکړئ</button>
        <button type="button" onclick="closeRescheduleModal()" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">لغوه</button>
    </div>
</form>