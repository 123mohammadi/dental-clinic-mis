<!DOCTYPE html>
<html>
<head>
    <title>Appointment Confirmation</title>
</head>
<body>
    <h1>Appointment Confirmed</h1>
    <p>Dear {{ $appointment->patient->name }},</p>
    <p>Your appointment has been successfully booked.</p>
    <ul>
        <li><strong>Doctor:</strong> {{ $appointment->doctor->name }}</li>
        <li><strong>Date:</strong> {{ $appointment->appointment_date }}</li>
        <li><strong>Time:</strong> {{ $appointment->start_time }} - {{ $appointment->end_time }}</li>
        <li><strong>Type:</strong> {{ ucfirst(str_replace('_', ' ', $appointment->appointment_type)) }}</li>
        @if($appointment->treatmentType)
        <li><strong>Treatment:</strong> {{ $appointment->treatmentType->name }}</li>
        @endif
        @if($appointment->notes)
        <li><strong>Notes:</strong> {{ $appointment->notes }}</li>
        @endif
    </ul>
    <p>Please arrive 15 minutes early.</p>
    <p>Best regards,<br>Dental Clinic Team</p>
</body>
</html>