@component('mail::message')

# {{ $healthMessage->subject }}

Hello {{ $healthMessage->patient->name }},

You have received a new health message:

**Type:** {{ $healthMessage->message_type }}

**Message:**
{{ $healthMessage->message }}

If you have any questions, please contact our clinic.

Thanks,<br>
{{ config('app.name') }}
@endcomponent