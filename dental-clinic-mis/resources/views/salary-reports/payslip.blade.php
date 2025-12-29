<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Payslip - {{ $calculation->doctorSalary->doctor->user->name }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2563eb;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .doctor-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f8fafc;
            border-radius: 8px;
        }
        .info-section {
            flex: 1;
        }
        .info-section h3 {
            margin: 0 0 10px 0;
            color: #2563eb;
            font-size: 16px;
        }
        .info-section p {
            margin: 5px 0;
        }
        .salary-breakdown {
            margin-bottom: 30px;
        }
        .breakdown-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .breakdown-table th,
        .breakdown-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        .breakdown-table th {
            background-color: #f8fafc;
            font-weight: bold;
            color: #374151;
        }
        .earnings {
            color: #059669;
        }
        .deductions {
            color: #dc2626;
        }
        .total {
            font-weight: bold;
            font-size: 18px;
            background-color: #f8fafc;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }
        .signature {
            width: 200px;
            text-align: center;
        }
        .signature-line {
            border-bottom: 1px solid #333;
            margin-top: 40px;
            padding-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dental Clinic Management System</h1>
        <p>Salary Payslip</p>
        <p>Month: {{ $calculation->month->format('F Y') }}</p>
    </div>

    <div class="doctor-info">
        <div class="info-section">
            <h3>Doctor Information</h3>
            <p><strong>Name:</strong> {{ $calculation->doctorSalary->doctor->user->name }}</p>
            <p><strong>Doctor ID:</strong> {{ $calculation->doctorSalary->doctor->doctor_id }}</p>
            <p><strong>Email:</strong> {{ $calculation->doctorSalary->doctor->user->email }}</p>
        </div>
        <div class="info-section">
            <h3>Salary Details</h3>
            <p><strong>Base Salary:</strong> ${{ number_format($calculation->doctorSalary->base_salary, 2) }}</p>
            <p><strong>Salary Type:</strong> {{ ucfirst($calculation->doctorSalary->salary_type) }}</p>
            <p><strong>Status:</strong>
                @if($calculation->locked)
                    <span style="color: #059669;">Approved</span>
                @else
                    <span style="color: #d97706;">Pending Approval</span>
                @endif
            </p>
        </div>
    </div>

    <div class="salary-breakdown">
        <h3>Salary Breakdown</h3>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Base Salary Earned</td>
                    <td class="earnings">${{ number_format($calculation->base_salary_earned, 2) }}</td>
                </tr>
                <tr>
                    <td>Procedure Earnings</td>
                    <td class="earnings">${{ number_format($calculation->procedure_earnings, 2) }}</td>
                </tr>
                <tr>
                    <td>Overtime Earnings</td>
                    <td class="earnings">${{ number_format($calculation->overtime_earnings, 2) }}</td>
                </tr>
                <tr>
                    <td>Bonuses</td>
                    <td class="earnings">${{ number_format($calculation->bonuses, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="2"><strong>Total Earnings</strong></td>
                </tr>
                <tr>
                    <td>Total Earnings</td>
                    <td class="earnings">${{ number_format($calculation->total_earnings, 2) }}</td>
                </tr>
                <tr>
                    <td>General Deductions</td>
                    <td class="deductions">-${{ number_format($calculation->deductions, 2) }}</td>
                </tr>
                <tr>
                    <td>Attendance Deductions</td>
                    <td class="deductions">-${{ number_format($calculation->attendance_deductions, 2) }}</td>
                </tr>
                <tr class="total">
                    <td><strong>Net Salary</strong></td>
                    <td><strong>${{ number_format($calculation->net_salary, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>

    @if($calculation->payments->count() > 0)
    <div class="salary-breakdown">
        <h3>Payment History</h3>
        <table class="breakdown-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Reference</th>
                </tr>
            </thead>
            <tbody>
                @foreach($calculation->payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date->format('M j, Y') }}</td>
                    <td>${{ number_format($payment->amount, 2) }}</td>
                    <td>{{ ucfirst($payment->payment_method) }}</td>
                    <td>{{ $payment->reference_number ?: 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="signature-section">
        <div class="signature">
            <div class="signature-line"></div>
            <p>Doctor Signature</p>
        </div>
        @if($calculation->approvedBy)
        <div class="signature">
            <div class="signature-line">{{ $calculation->approvedBy->name }}</div>
            <p>Approved By</p>
            <p style="font-size: 12px; color: #666;">{{ $calculation->approved_at->format('M j, Y') }}</p>
        </div>
        @else
        <div class="signature">
            <div class="signature-line"></div>
            <p>Approval Pending</p>
        </div>
        @endif
    </div>

    <div class="footer">
        <p>This payslip was generated on {{ now()->format('M j, Y \a\t g:i A') }}</p>
        <p>Dental Clinic Management System - Confidential Document</p>
    </div>
</body>
</html>