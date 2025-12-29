@extends('layouts.app')

@section('title', __('Create New Invoice'))

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <!-- Header -->
    <div class="bg-gradient-to-r from-[#4361EE] to-[#3651D4] text-white rounded-lg shadow-lg p-6 mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">{{ __('Create New Invoice') }}</h1>
                <p class="text-blue-100">{{ __('Generate professional invoices for patient treatments') }}</p>
            </div>
            <div class="text-right">
                <div class="text-2xl font-bold">{{ __('Admin User') }} (admin)</div>
                <div class="text-sm text-blue-100">{{ __('Full Access') }}</div>
            </div>
        </div>
    </div>

    <!-- Language Toggle (دا یې لرې کړل شول لکه څنګه مو چې غوښتل) -->
    <!-- هیڅ زبان بدلون بټن نه ښودل کیږي -->

    <!-- Main Form -->
    <form action="{{ route('billing.store') }}" method="POST" id="invoice-form" class="bg-white shadow-lg rounded-lg overflow-hidden">
        @csrf

        <!-- Form Header -->
        <div class="bg-gray-50 px-6 py-4 border-b">
            <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-6 h-6 text-[#4361EE]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2-2z"/>
                </svg>
                {{ __('Invoice Details') }}
            </h2>
        </div>

        <div class="p-8">
            <!-- Patient & Treatment Selection -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Patient Selection -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-[#4361EE]/20 pb-2">{{ __('Patient') }}</h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Select Patient') }}</label>
                        <select name="patient_id" id="patient-select" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#4361EE] focus:border-[#4361EE] @error('patient_id') border-red-500 @enderror">
                            <option value="">{{ __('Choose a patient...') }}</option>
                            @foreach(\App\Models\Patient::orderBy('name')->get() as $patient)
                                <option value="{{ $patient->id }}"
                                        data-phone="{{ $patient->phone }}"
                                        data-email="{{ $patient->email }}"
                                        {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->name }} ({{ $patient->patient_id ?? $patient->id }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Patient Info Display -->
                    <div id="patient-info" class="hidden bg-[#4361EE]/5 p-4 rounded-lg border border-[#4361EE]/20">
                        <h4 class="font-medium text-[#4361EE] mb-2">{{ __('Patient Information') }}</h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div><span class="text-[#4361EE] font-medium">{{ __('Phone') }}:</span> <span id="patient-phone"></span></div>
                            <div><span class="text-[#4361EE] font-medium">{{ __('Email') }}:</span> <span id="patient-email"></span></div>
                        </div>
                    </div>
                </div>

                <!-- Treatment Selection -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 border-b border-[#4361EE]/20 pb-2">{{ __('Treatment (Optional)') }}</h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Select Treatment') }}</label>
                        <select name="treatment_id" id="treatment-select"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#4361EE] focus:border-[#4361EE] disabled:bg-gray-100">
                            <option value="">{{ __('No treatment selected') }}</option>
                        </select>
                        <p class="text-sm text-gray-500 mt-1">{{ __('Select a patient first to see available treatments') }}</p>
                    </div>

                    <!-- Treatment Info Display -->
                    <div id="treatment-info" class="hidden bg-[#4361EE]/5 p-4 rounded-lg border border-[#4361EE]/20">
                        <h4 class="font-medium text-[#4361EE] mb-2">{{ __('Treatment Information') }}</h4>
                        <div class="space-y-2 text-sm">
                            <div><span class="text-[#4361EE] font-medium">{{ __('Type') }}:</span> <span id="treatment-type"></span></div>
                            <div><span class="text-[#4361EE] font-medium">{{ __('Doctor') }}:</span> <span id="treatment-doctor"></span></div>
                            <div><span class="text-[#4361EE] font-medium">{{ __('Date') }}:</span> <span id="treatment-date"></span></div>
                            <div><span class="text-[#4361EE] font-medium">{{ __('Cost') }}:</span> <span id="treatment-cost"></span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Details -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Invoice Date') }}</label>
                    <input type="date" name="invoice_date" value="{{ old('invoice_date', now()->format('Y-m-d')) }}" required, required
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#4361EE] focus:border-[#4361EE] @error('invoice_date') border-red-500 @enderror">
                    @error('invoice_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Due Date') }}</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#4361EE] focus:border-[#4361EE]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Status') }}</label>
                    <div class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-50 text-gray-700">
                        {{ __('Pending') }}
                    </div>
                </div>
            </div>

            <!-- Financial Calculations -->
            <div class="bg-gray-50 rounded-lg p-6 mb-8 border border-[#4361EE]/10">
                <h3 class="text-lg font-medium text-gray-900 mb-6">{{ __('Financial Details') }}</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Subtotal') }}</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="subtotal" id="subtotal" value="{{ old('subtotal') }}" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-[#4361EE] focus:border-[#4361EE] @error('subtotal') border-red-500 @enderror"
                                   placeholder="0.00">
                            <span class="absolute right-3 top-3 text-gray-500 font-medium">AFN</span>
                        </div>
                        @error('subtotal') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Discount') }}</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="discount" id="discount" value="{{ old('discount', 0) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-[#4361EE] focus:border-[#4361EE]"
                                   placeholder="0.00">
                            <span class="absolute right-3 top-3 text-gray-500 font-medium">AFN</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Tax') }}</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="tax" id="tax" value="{{ old('tax', 0) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:ring-2 focus:ring-[#4361EE] focus:border-[#4361EE]"
                                   placeholder="0.00">
                            <span class="absolute right-3 top-3 text-gray-500 font-medium">AFN</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Total') }}</label>
                        <div class="relative">
                            <input type="text" id="total" readonly
                                   class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 bg-gray-100 text-gray-900 font-bold text-lg"
                                   value="0.00">
                            <span class="absolute right-3 top-3 text-gray-700 font-bold">AFN</span>
                        </div>
                    </div>
                </div>

                <!-- Calculation Summary -->
                <div class="mt-6 p-6 bg-white rounded-lg border-2 border-[#4361EE]/20 shadow-sm">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                        <div>
                            <div class="text-3xl font-bold text-[#4361EE]" id="display-subtotal">0.00</div>
                            <div class="text-gray-600 text-sm">{{ __('Subtotal') }}</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-red-600" id="display-discount">0.00</div>
                            <div class="text-gray-600 text-sm">{{ __('Discount') }}</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-green-600" id="display-tax">0.00</div>
                            <div class="text-gray-600 text-sm">{{ __('Tax') }}</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-[#4361EE]" id="display-total">0.00</div>
                            <div class="text-gray-600 text-sm">{{ __('Total') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
                <textarea name="notes" rows="5" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#4361EE] focus:border-[#4361EE]"
                          placeholder="{{ __('Add any additional notes or special instructions...') }}">{{ old('notes') }}</textarea>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-between items-center pt-6 border-t">
                <a href="{{ route('billing.index') }}" class="bg-gray-600 text-white px-8 py-3 rounded-lg hover:bg-gray-700 font-medium transition shadow-md">
                    {{ __('Cancel') }}
                </a>

                <div class="flex gap-4">
                    <button type="button" onclick="resetForm()" class="bg-yellow-500 text-white px-8 py-3 rounded-lg hover:bg-yellow-600 font-medium transition shadow-md">
                        {{ __('Reset Form') }}
                    </button>
                    <button type="submit" class="bg-[#4361EE] text-white px-10 py-3 rounded-lg hover:bg-[#3651D4] font-medium flex items-center gap-3 transition shadow-md text-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ __('Create Invoice') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// د ژبني بدلون فنکشن او بټن یې لرې شوي، نو دا فنکشن هم اړتیا نشته
// function setLanguage(lang) { ... } <-- لرې شو

// Auto-calculation
function calculateTotal() {
    const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const tax = parseFloat(document.getElementById('tax').value) || 0;

    const total = subtotal - discount + tax;

    document.getElementById('total').value = total.toFixed(2);
    document.getElementById('display-subtotal').textContent = subtotal.toFixed(2);
    document.getElementById('display-discount').textContent = discount.toFixed(2);
    document.getElementById('display-tax').textContent = tax.toFixed(2);
    document.getElementById('display-total').textContent = total.toFixed(2);
}

// Patient selection handler
document.getElementById('patient-select').addEventListener('change', function() {
    const patientId = this.value;
    const patientInfo = document.getElementById('patient-info');
    const treatmentSelect = document.getElementById('treatment-select');

    if (patientId) {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('patient-phone').textContent = selectedOption.getAttribute('data-phone') || 'N/A';
        document.getElementById('patient-email').textContent = selectedOption.getAttribute('data-email') || 'N/A';
        patientInfo.classList.remove('hidden');

        fetch(`/api/patients/${patientId}/treatments`)
            .then(response => response.json())
            .then(data => {
                treatmentSelect.innerHTML = '<option value="">{{ __("Choose a treatment...") }}</option>';
                data.forEach(treatment => {
                    const option = document.createElement('option');
                    option.value = treatment.id;
                    option.textContent = `${treatment.treatment_type.name} - ${treatment.treatment_date}`;
                    option.setAttribute('data-cost', treatment.cost || 0);
                    option.setAttribute('data-type', treatment.treatment_type.name);
                    option.setAttribute('data-doctor', treatment.doctor.name);
                    option.setAttribute('data-date', treatment.treatment_date);
                    treatmentSelect.appendChild(option);
                });
                treatmentSelect.disabled = false;
            })
            .catch(error => {
                console.error('Error loading treatments:', error);
                treatmentSelect.disabled = true;
            });
    } else {
        patientInfo.classList.add('hidden');
        document.getElementById('treatment-info').classList.add('hidden');
        treatmentSelect.innerHTML = '<option value="">{{ __("No treatment selected") }}</option>';
        treatmentSelect.disabled = true;
    }
});

// Treatment selection handler
document.getElementById('treatment-select').addEventListener('change', function() {
    const treatmentInfo = document.getElementById('treatment-info');

    if (this.value) {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('treatment-type').textContent = selectedOption.getAttribute('data-type');
        document.getElementById('treatment-doctor').textContent = selectedOption.getAttribute('data-doctor');
        document.getElementById('treatment-date').textContent = selectedOption.getAttribute('data-date');
        document.getElementById('treatment-cost').textContent = selectedOption.getAttribute('data-cost') + ' AFN';

        const cost = parseFloat(selectedOption.getAttribute('data-cost')) || 0;
        document.getElementById('subtotal').value = cost.toFixed(2);

        treatmentInfo.classList.remove('hidden');
        calculateTotal();
    } else {
        treatmentInfo.classList.add('hidden');
    }
});

// Auto-calculate on input change
['subtotal', 'discount', 'tax'].forEach(id => {
    document.getElementById(id).addEventListener('input', calculateTotal);
});

// Reset form
function resetForm() {
    document.getElementById('invoice-form').reset();
    document.getElementById('patient-info').classList.add('hidden');
    document.getElementById('treatment-info').classList.add('hidden');
    document.getElementById('treatment-select').disabled = true;
    document.getElementById('treatment-select').innerHTML = '<option value="">{{ __("No treatment selected") }}</option>';
    calculateTotal();
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    calculateTotal();
});
</script>
@endsection