<!DOCTYPE html>
<html lang="ps">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $billing->invoice_number }}</title>
    <style>
        @page {
            margin: 1cm;
            size: A4;
        }
        body {
            font-family: 'DejaVu Sans', 'Arial Unicode MS', sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 10mm;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15mm;
            text-align: center;
            border-radius: 8px 8px 0 0;
            margin-bottom: 10mm;
        }
        .clinic-info {
            border-bottom: 2px solid #667eea;
            padding-bottom: 5mm;
            margin-bottom: 8mm;
        }
        .invoice-details {
            display: table;
            width: 100%;
            margin-bottom: 8mm;
        }
        .invoice-details > div {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .section {
            margin-bottom: 8mm;
        }
        .section h3 {
            color: #667eea;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 2mm;
            margin-bottom: 4mm;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3mm;
            font-size: 11px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 3mm;
            text-align: right;
        }
        th {
            background: #f9fafb;
            font-weight: bold;
            color: #374151;
        }
        .total-row {
            background: #f3f4f6;
            font-weight: bold;
            font-size: 12px;
        }
        .grand-total {
            background: #667eea;
            color: white;
            font-size: 14px;
            font-weight: bold;
        }
        .status-badge {
            padding: 1mm 3mm;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .status-paid { background: #d1fae5; color: #065f46; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-partially_paid { background: #dbeafe; color: #1e40af; }
        .status-overdue { background: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 15mm;
            padding-top: 5mm;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 10px;
        }
        .payment-summary {
            background: #f8fafc;
            padding: 4mm;
            border-radius: 4px;
            margin-top: 3mm;
        }
        .clinic-logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 2mm;
        }
        .clinic-details {
            font-size: 10px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="clinic-logo">🦷 Dental Clinic MIS</div>
        <h1 style="margin: 5mm 0; font-size: 18px;">دندان کلینیک انوایس</h1>
        <h2 style="margin: 0; font-size: 16px;">Invoice #{{ $billing->invoice_number }}</h2>
    </div>

    <!-- Clinic Info -->
    <div class="clinic-info">
        <div style="display: table; width: 100%;">
            <div style="display: table-cell; width: 50%; vertical-align: top;">
                <strong>د کلینیک پته:</strong><br>
                کابل، افغانستان<br>
                تلفن: +93 XX XXX XXXX<br>
                ایمیل: info@dentalclinic.af
            </div>
            <div style="display: table-cell; width: 50%; vertical-align: top; text-align: left;">
                <strong>Invoice Details:</strong><br>
                Invoice Date: {{ $billing->invoice_date->format('M j, Y') }}<br>
                Due Date: {{ $billing->due_date ? $billing->due_date->format('M j, Y') : 'N/A' }}<br>
                Status: <span class="status-badge status-{{ $billing->status }}">
                    @switch($billing->status)
                        @case('paid') پرداخت شوی @break
                        @case('pending') پاتې @break
                        @case('partially_paid') جزوی پرداخت @break
                        @case('overdue') تېر مهاله @break
                        @default {{ $billing->status }}
                    @endswitch
                </span>
            </div>
        </div>
    </div>

    <!-- Patient & Treatment Info -->
    <div class="invoice-details">
        <div>
            <h3>د مریض معلومات</h3>
            <table style="margin-top: 2mm;">
                <tr><td><strong>نوم:</strong></td><td>{{ $billing->patient->name }}</td></tr>
                <tr><td><strong>مریض ID:</strong></td><td>{{ $billing->patient->patient_id ?? 'N/A' }}</td></tr>
                <tr><td><strong>فون:</strong></td><td>{{ $billing->patient->phone ?? 'N/A' }}</td></tr>
                <tr><td><strong>ایمیل:</strong></td><td>{{ $billing->patient->email ?? 'N/A' }}</td></tr>
            </table>
        </div>
        <div>
            <h3>د ټریټمنټ معلومات</h3>
            @if($billing->treatment)
                <table style="margin-top: 2mm;">
                    <tr><td><strong>ټریټمنټ:</strong></td><td>{{ $billing->treatment->treatmentType->name }}</td></tr>
                    <tr><td><strong>ډاکټر:</strong></td><td>{{ $billing->treatment->doctor->name }}</td></tr>
                    <tr><td><strong>نیټه:</strong></td><td>{{ $billing->treatment->treatment_date->format('M j, Y') }}</td></tr>
                    <tr><td><strong>حالت:</strong></td><td>{{ ucfirst(str_replace('_', ' ', $billing->treatment->status)) }}</td></tr>
                </table>
            @else
                <p style="color: #6b7280; font-style: italic;">هیڅ ټریټمنټ نه دی تړلی</p>
            @endif
        </div>
    </div>

    <!-- Invoice Breakdown -->
    <div class="section">
        <h3>د انوایس تفصیل</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 60%;">توضیحات</th>
                    <th style="width: 40%;">مقدار (AFN)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>سبټوټل</td>
                    <td>{{ number_format($billing->subtotal, 2) }}</td>
                </tr>
                @if($billing->discount > 0)
                <tr>
                    <td>ډسکاونټ</td>
                    <td style="color: #059669;">-{{ number_format($billing->discount, 2) }}</td>
                </tr>
                @endif
                @if($billing->tax > 0)
                <tr>
                    <td>ټیکس</td>
                    <td>{{ number_format($billing->tax, 2) }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td><strong>ټولټال</strong></td>
                    <td><strong>{{ number_format($billing->total, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Payment Summary -->
    <div class="payment-summary">
        <h4 style="margin: 0 0 3mm 0; color: #374151;">د پیسو خلاصه</h4>
        <div style="display: table; width: 100%;">
            <div style="display: table-cell; width: 33%; text-align: center;">
                <div style="font-size: 14px; font-weight: bold; color: #059669;">{{ number_format($billing->paid_amount, 2) }} AFN</div>
                <div style="font-size: 10px; color: #6b7280;">پرداخت شوی</div>
            </div>
            <div style="display: table-cell; width: 33%; text-align: center;">
                <div style="font-size: 14px; font-weight: bold; color: #dc2626;">{{ number_format($billing->remaining_amount, 2) }} AFN</div>
                <div style="font-size: 10px; color: #6b7280;">پاتې</div>
            </div>
            <div style="display: table-cell; width: 34%; text-align: center;">
                <div style="font-size: 14px; font-weight: bold; color: #7c3aed;">{{ number_format($billing->total, 2) }} AFN</div>
                <div style="font-size: 10px; color: #6b7280;">ټولټال</div>
            </div>
        </div>
    </div>

    <!-- Payment History -->
    @if($billing->payments->count() > 0)
    <div class="section">
        <h3>د پیسو تاریخچه</h3>
        <table>
            <thead>
                <tr>
                    <th>نیټه</th>
                    <th>مقدار</th>
                    <th>طریقه</th>
                    <th>نوټس</th>
                </tr>
            </thead>
            <tbody>
                @foreach($billing->payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date->format('M j, Y') }}</td>
                    <td>{{ number_format($payment->amount, 2) }}</td>
                    <td>
                        @switch($payment->payment_method)
                            @case('cash') کیش @break
                            @case('card') کارټ @break
                            @case('bank_transfer') بانک ټرانسفر @break
                            @default {{ $payment->payment_method }}
                        @endswitch
                    </td>
                    <td>{{ $payment->notes ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Notes -->
    @if($billing->notes)
    <div class="section">
        <h3>نوټس</h3>
        <div style="background: #f9fafb; padding: 4mm; border-radius: 4px; border-left: 4px solid #667eea;">
            {{ $billing->notes }}
        </div>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p><strong>د Dental Clinic MIS سیستم</strong></p>
        <p>مننه چې زموږ کلینیک مو انتخاب کړی! د هر ډول پوښتنو لپاره موږ سره اړیکه ونیسئ.</p>
        <p style="margin-top: 2mm;">Generated on: {{ now()->format('M j, Y \a\t g:i A') }}</p>
    </div>
</div>
</body>
</html>