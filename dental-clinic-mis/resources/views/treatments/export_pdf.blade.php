<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ټریټمنټ ریکارډ - {{ $patient->name }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .clinic-name {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .patient-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .treatment-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .treatment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
        }
        .treatment-title {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-completed { background: #dcfce7; color: #166534; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-follow_up { background: #dbeafe; color: #1e40af; }
        .treatment-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        .detail-item {
            margin-bottom: 8px;
        }
        .detail-label {
            font-weight: bold;
            color: #374151;
        }
        .notes-section {
            background: #f9fafb;
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
        }
        .images-section {
            margin-top: 15px;
        }
        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            gap: 10px;
        }
        .treatment-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }
        @media print {
            body { margin: 0; }
            .treatment-card { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-name">ډینټل کلینیک مینیجمنټ سسټم</div>
        <h1>ټریټمنټ ریکارډ</h1>
    </div>

    <div class="patient-info">
        <h2>{{ $patient->name }}</h2>
        <div class="treatment-details">
            <div class="detail-item">
                <span class="detail-label">تلیفون:</span> {{ $patient->phone }}
            </div>
            <div class="detail-item">
                <span class="detail-label">پتہ:</span> {{ $patient->address }}
            </div>
            <div class="detail-item">
                <span class="detail-label">د زیږیدنې نیټه:</span> {{ $patient->date_of_birth ? $patient->date_of_birth->format('Y-m-d') : 'نشته' }}
            </div>
            <div class="detail-item">
                <span class="detail-label">ټریټمنټونه:</span> {{ $treatments->count() }}
            </div>
        </div>
    </div>

    @foreach($treatments as $treatment)
        <div class="treatment-card">
            <div class="treatment-header">
                <div class="treatment-title">
                    {{ $treatment->treatmentType->name }}
                    <br>
                    <small style="font-weight: normal; color: #6b7280;">{{ $treatment->procedure_type_label }}</small>
                </div>
                <div>
                    <span class="status-badge status-{{ $treatment->status }}">
                        {{ ucfirst(str_replace('_', ' ', $treatment->status)) }}
                    </span>
                    <br>
                    <small style="color: #6b7280;">{{ $treatment->treatment_date->format('Y-m-d') }}</small>
                </div>
            </div>

            <div class="treatment-details">
                <div>
                    <div class="detail-item">
                        <span class="detail-label">ډاکټر:</span> {{ $treatment->doctor->name }}
                    </div>
                    @if($treatment->cost)
                        <div class="detail-item">
                            <span class="detail-label">لګښت:</span> {{ number_format($treatment->cost, 2) }} AFN
                        </div>
                    @endif
                    @if($treatment->appointment)
                        <div class="detail-item">
                            <span class="detail-label">اپواینټمنټ:</span> {{ $treatment->appointment->appointment_date }}
                        </div>
                    @endif
                </div>
                <div>
                    @if($treatment->medications)
                        <div class="detail-item">
                            <span class="detail-label">درمل:</span> {{ $treatment->medications }}
                        </div>
                    @endif
                    @if($treatment->follow_up_date)
                        <div class="detail-item">
                            <span class="detail-label">فالو اپ:</span> {{ $treatment->follow_up_date->format('Y-m-d') }}
                        </div>
                    @endif
                </div>
            </div>

            @if($treatment->notes)
                <div class="notes-section">
                    <strong>نوټس:</strong><br>
                    {{ $treatment->notes }}
                </div>
            @endif

            @if($treatment->images && count($treatment->images) > 0)
                <div class="images-section">
                    <strong>عکسونه:</strong>
                    <div class="images-grid">
                        @foreach($treatment->images as $image)
                            <img src="{{ asset('storage/' . $image) }}" alt="Treatment Image" class="treatment-image">
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @endforeach

    <div class="footer">
        <p>د چاپ نیټه: {{ now()->format('Y-m-d H:i') }}</p>
        <p>ډینټل کلینیک مینیجمنټ سسټم - ریکارډ</p>
    </div>
</body>
</html>