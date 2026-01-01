@extends('layouts.app')

@section('title', 'راپورونه او احصائیه')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-indigo-700 mb-8">راپورونه او احصائیه</h1>

    <!-- Report Type Tabs -->
    <div class="mb-8">
        <nav class="flex flex-wrap gap-2 bg-white shadow rounded-lg p-4">
            @foreach($allowedReports as $key => $label)
                <a href="{{ route('reports.index', ['type' => $key] + request()->query()) }}"
                   class="px-4 py-2 rounded-md text-sm font-medium {{ $currentReport === $key ? 'bg-indigo-600 text-white' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>

    <!-- Filters -->
    <form method="GET" class="bg-white shadow rounded-lg p-6 mb-8">
        <input type="hidden" name="type" value="{{ $currentReport }}">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">د نیټې څخه</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="mt-1 w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">تر نیټې پورې</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="mt-1 w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">ډاکټر</label>
                <select name="doctor_id" class="mt-1 w-full border rounded px-3 py-2">
                    <option value="">ټول ډاکټران</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ $doctorId == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if($currentReport === 'treatments' || $currentReport === 'analytics')
            <div>
                <label class="block text-sm font-medium text-gray-700">د ټریټمنټ ډول</label>
                <select name="treatment_type_id" class="mt-1 w-full border rounded px-3 py-2">
                    <option value="">ټول ډولونه</option>
                    @foreach($treatmentTypes as $type)
                        <option value="{{ $type->id }}" {{ request('treatment_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            @if(in_array($currentReport, ['patients', 'appointments', 'billing']))
            <div>
                <label class="block text-sm font-medium text-gray-700">حالت</label>
                <select name="status" class="mt-1 w-full border rounded px-3 py-2">
                    <option value="">ټول</option>
                    @if($currentReport === 'patients')
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>فعال</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غیر فعال</option>
                    @elseif($currentReport === 'appointments')
                        <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>مهم</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>بشپړ</option>
                        <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>لغو شوی</option>
                        <option value="no_show" {{ request('status') == 'no_show' ? 'selected' : '' }}>نه حاضر</option>
                    @elseif($currentReport === 'billing')
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>پرداخت شوی</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>معوق</option>
                    @endif
                </select>
            </div>
            @endif
            <div class="flex items-end">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                    فلټر کړئ
                </button>
            </div>
        </div>
    </form>

    <!-- Report Content Based on Type -->
    @if($currentReport === 'dashboard')
        @include('reports.partials.dashboard')
    @elseif($currentReport === 'patients')
        @include('reports.partials.patients')
    @elseif($currentReport === 'appointments')
        @include('reports.partials.appointments')
    @elseif($currentReport === 'treatments')
        @include('reports.partials.treatments')
    @elseif($currentReport === 'billing')
        @include('reports.partials.billing')
    @elseif($currentReport === 'inventory')
        @include('reports.partials.inventory')
    @elseif($currentReport === 'analytics')
        @include('reports.partials.analytics')

    <!-- Financial Reports -->
    @elseif($currentReport === 'daily_revenue')
        @include('reports.partials.financial.daily_revenue')
    @elseif($currentReport === 'monthly_revenue')
        @include('reports.partials.financial.monthly_revenue')
    @elseif($currentReport === 'annual_revenue')
        @include('reports.partials.financial.annual_revenue')
    @elseif($currentReport === 'expenses')
        @include('reports.partials.financial.expenses')
    @elseif($currentReport === 'profit_loss')
        @include('reports.partials.financial.profit_loss')
    @elseif($currentReport === 'cash_flow')
        @include('reports.partials.financial.cash_flow')
    @elseif($currentReport === 'balance_sheet')
        @include('reports.partials.financial.balance_sheet')

    <!-- Medical Reports -->
    @elseif($currentReport === 'patient_count')
        @include('reports.partials.medical.patient_count')
    @elseif($currentReport === 'treatment_count')
        @include('reports.partials.medical.treatment_count')
    @elseif($currentReport === 'treatment_types')
        @include('reports.partials.medical.treatment_types')
    @elseif($currentReport === 'doctor_performance')
        @include('reports.partials.medical.doctor_performance')
    @elseif($currentReport === 'patient_visit_rate')
        @include('reports.partials.medical.patient_visit_rate')

    <!-- Administrative Reports -->
    @elseif($currentReport === 'employee_attendance')
        @include('reports.partials.administrative.employee_attendance')
    @elseif($currentReport === 'equipment_status')
        @include('reports.partials.administrative.equipment_status')
    @elseif($currentReport === 'stock_reports')
        @include('reports.partials.administrative.stock_reports')
    @elseif($currentReport === 'appointment_reports')
        @include('reports.partials.administrative.appointment_reports')
    @endif

    <!-- Export Buttons -->
    <div class="flex flex-wrap justify-end gap-2 mb-8">
        <a href="{{ route('reports.export') }}?format=pdf&type={{ $currentReport }}&{{ http_build_query(request()->except(['format', 'type'])) }}"
           class="bg-red-600 text-white px-6 py-3 rounded hover:bg-red-700">
            PDF ډاونلوډ
        </a>

        <a href="{{ route('reports.export') }}?format=excel&type={{ $currentReport }}&{{ http_build_query(request()->except(['format', 'type'])) }}"
           class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
            Excel ډاونلوډ
        </a>

        <a href="{{ route('reports.export') }}?format=csv&type={{ $currentReport }}&{{ http_build_query(request()->except(['format', 'type'])) }}"
           class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">
            CSV ډاونلوډ
        </a>
    </div>
</div>
@endsection
