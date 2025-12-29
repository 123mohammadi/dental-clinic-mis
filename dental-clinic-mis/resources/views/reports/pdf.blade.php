<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst($type ?? 'dashboard') }} Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Arial Unicode MS', sans-serif;
            font-size: 12px;
            direction: rtl;
            text-align: right;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .summary {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: right;
        }
        th {
            background: #f2f2f2;
            font-weight: bold;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0 10px 0;
            color: #333;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .stat-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
        }
        .stat-label {
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>راپور - {{ ucfirst($type ?? 'dashboard') }}</h1>
    <p><strong>دوره:</strong> {{ $startDate ?? now()->format('Y-m-d') }} → {{ $endDate ?? now()->format('Y-m-d') }}</p>
    <p><strong>تولید شوی:</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
</div>

@if(($type ?? 'dashboard') === 'dashboard')
    <!-- Dashboard Summary -->
    <div class="summary">
        <h2 class="section-title">لنډیز</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['totalRevenue'] ?? 0, 2) }} AFN</div>
                <div class="stat-label">ټول عاید</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ number_format($data['pendingPayments'] ?? 0, 2) }} AFN</div>
                <div class="stat-label">معلق پرداخت</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $data['newPatients'] ?? 0 }}</div>
                <div class="stat-label">نوي مریضان</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $data['totalAppointments'] ?? 0 }}</div>
                <div class="stat-label">ټایمنټونه</div>
            </div>
        </div>
    </div>
@elseif(($type ?? 'dashboard') === 'patients')
    <!-- Patients Report -->
    <h2 class="section-title">د مریضانو راپور</h2>
    <table>
        <thead>
            <tr>
                <th>آی ډي</th>
                <th>نوم</th>
                <th>تلفن</th>
                <th>ایمیل</th>
                <th>حالت</th>
                <th>ټایمنټونه</th>
                <th>ټریټمنټونه</th>
                <th>د ثبت نیټه</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['patients'] ?? [] as $patient)
            <tr>
                <td>{{ $patient->patient_id ?? $patient->id }}</td>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->phone }}</td>
                <td>{{ $patient->email }}</td>
                <td>{{ $patient->status === 'active' ? 'فعال' : 'غیر فعال' }}</td>
                <td>{{ $patient->appointments->count() }}</td>
                <td>{{ $patient->treatments->count() }}</td>
                <td>{{ $patient->created_at->format('Y-m-d') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">هیڅ مریض نه دی موندل شوی</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@elseif(($type ?? 'dashboard') === 'appointments')
    <!-- Appointments Report -->
    <h2 class="section-title">د ټایمنټونو راپور</h2>
    <table>
        <thead>
            <tr>
                <th>آی ډي</th>
                <th>نیټه</th>
                <th>مریض</th>
                <th>ډاکټر</th>
                <th>حالت</th>
                <th>یادښتونه</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['appointments'] ?? [] as $appointment)
            <tr>
                <td>{{ $appointment->id }}</td>
                <td>{{ $appointment->appointment_date }}</td>
                <td>{{ $appointment->patient->name }}</td>
                <td>{{ $appointment->doctor->name }}</td>
                <td>{{ $appointment->status === 'completed' ? 'بشپړ' : ($appointment->status === 'scheduled' ? 'مهم' : $appointment->status) }}</td>
                <td>{{ $appointment->notes ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">هیڅ ټایمنټ نه دی موندل شوی</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@elseif(($type ?? 'dashboard') === 'treatments')
    <!-- Treatments Report -->
    <h2 class="section-title">د ټریټمنټونو راپور</h2>
    <table>
        <thead>
            <tr>
                <th>آی ډي</th>
                <th>مریض</th>
                <th>ډاکټر</th>
                <th>د ټریټمنټ ډول</th>
                <th>لګښت</th>
                <th>حالت</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['treatments'] ?? [] as $treatment)
            <tr>
                <td>{{ $treatment->id }}</td>
                <td>{{ $treatment->patient->name }}</td>
                <td>{{ $treatment->doctor->name }}</td>
                <td>{{ $treatment->treatmentType->name }}</td>
                <td>{{ number_format($treatment->cost, 2) }} AFN</td>
                <td>بشپړ</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">هیڅ ټریټمنټ نه دی موندل شوی</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@elseif(($type ?? 'dashboard') === 'billing')
    <!-- Billing Report -->
    <h2 class="section-title">د بلینګ راپور</h2>
    <table>
        <thead>
            <tr>
                <th>آی ډي</th>
                <th>مریض</th>
                <th>د انوایس نیټه</th>
                <th>ټول</th>
                <th>حالت</th>
                <th>د پرداخت میتود</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['billings'] ?? [] as $billing)
            <tr>
                <td>{{ $billing->id }}</td>
                <td>{{ $billing->patient->name }}</td>
                <td>{{ $billing->invoice_date }}</td>
                <td>{{ number_format($billing->total, 2) }} AFN</td>
                <td>{{ $billing->status === 'paid' ? 'پرداخت شوی' : 'معلق' }}</td>
                <td>{{ $billing->payment_method ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">هیڅ انوایس نه دی موندل شوی</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@elseif(($type ?? 'dashboard') === 'inventory')
    <!-- Inventory Report -->
    <h2 class="section-title">د موجوده توکو راپور</h2>
    <table>
        <thead>
            <tr>
                <th>آی ډي</th>
                <th>د توکي نوم</th>
                <th>تراکنش ډول</th>
                <th>مقدار</th>
                <th>کاروونکی</th>
                <th>نیټه</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['transactions'] ?? [] as $transaction)
            <tr>
                <td>{{ $transaction->id }}</td>
                <td>{{ $transaction->inventory->item_name }}</td>
                <td>{{ $transaction->type === 'incoming' ? 'راغلی' : 'وتلی' }}</td>
                <td>{{ $transaction->quantity }}</td>
                <td>{{ $transaction->user?->name ?? 'سیستم' }}</td>
                <td>{{ $transaction->created_at->format('Y-m-d') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">هیڅ تراکنش نه دی موندل شوی</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endif

<div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
    <p>د کلینیک د مدیریت سیسټم لخوا تولید شوی راپور</p>
</div>

</body>
</html>
