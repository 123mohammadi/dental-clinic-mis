<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نسخه - {{ $prescription->patient->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 20px;
            direction: rtl;
            text-align: right;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .clinic-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .clinic-info {
            font-size: 14px;
            color: #666;
        }
        .prescription-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .patient-info, .prescription-details {
            width: 48%;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .notes {
            margin-top: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid #007bff;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 20px;
        }
        .signature {
            margin-top: 40px;
            text-align: left;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="clinic-name">ډینټل کلینیک</div>
        <div class="clinic-info">
            پته: [کلینیک پته]<br>
            فون: [کلینیک فون]<br>
            ایمیل: [کلینیک ایمیل]
        </div>
    </div>

    <!-- Prescription Info -->
    <div class="prescription-info">
        <div class="patient-info">
            <div class="section-title">د مریض معلومات</div>
            <p><strong>نوم:</strong> {{ $prescription->patient->name }}</p>
            <p><strong>ID:</strong> {{ $prescription->patient->patient_id }}</p>
            <p><strong>عمر:</strong> {{ $prescription->patient->age ?? 'نامعلوم' }}</p>
            <p><strong>جنس:</strong>
                @if($prescription->patient->gender == 'male') نارینه
                @elseif($prescription->patient->gender == 'female') ښځینه
                @else نور
                @endif
            </p>
            <p><strong>فون:</strong> {{ $prescription->patient->phone }}</p>
        </div>

        <div class="prescription-details">
            <div class="section-title">د نسخې معلومات</div>
            <p><strong>نسخه ID:</strong> #{{ $prescription->id }}</p>
            <p><strong>ډاکټر:</strong> {{ $prescription->doctor->name ?? 'نامعلوم' }}</p>
            <p><strong>د نسخې نیټه:</strong> {{ $prescription->prescription_date->format('Y-m-d') }}</p>
            @if($prescription->treatment)
                <p><strong>درملنه:</strong> {{ $prescription->treatment->treatmentType->name ?? 'نامعلوم' }}</p>
            @endif
        </div>
    </div>

    <!-- Medicines -->
    <div class="section-title">درمل</div>
    <table>
        <thead>
            <tr>
                <th>نوم</th>
                <th>مقدار</th>
                <th>د اخیستلو طریقه</th>
                <th>د ورځو شمیر</th>
                <th>لارښوونې</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->medications as $medicine)
                <tr>
                    <td>{{ $medicine['name'] }}</td>
                    <td>{{ $medicine['dosage'] }}</td>
                    <td>{{ $medicine['frequency'] }}</td>
                    <td>{{ $medicine['duration'] }}</td>
                    <td>{{ $medicine['instructions'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Notes -->
    @if($prescription->notes)
        <div class="notes">
            <div class="section-title">اضافي لارښوونې</div>
            <p>{{ $prescription->notes }}</p>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>د ډاکټر لاسلیک</p>
        <div class="signature">
            _______________________________<br>
            {{ $prescription->doctor->name ?? 'نامعلوم' }}
        </div>
    </div>
</body>
</html>