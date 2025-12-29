<table border="1">
    <thead>
    <tr>
        <th colspan="4" style="text-align:center; font-size:18px; background:#4f46e5; color:white;">
            انوایس - {{ $billing->invoice_number }}
        </th>
    </tr>
    <tr>
        <th>توضیحات</th>
        <th>مریض</th>
        <th>نیټه</th>
        <th>حالت</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>مریض نوم</td>
        <td>{{ $billing->patient->name }}</td>
        <td>{{ $billing->invoice_date->format('Y-m-d') }}</td>
        <td>{{ __($billing->status) }}</td>
    </tr>
    </tbody>
</table>

<br>

<table border="1">
    <thead>
    <tr>
        <th>توضیحات</th>
        <th>مقدار (AFN)</th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td>سبټوټل</td>
        <td>{{ number_format($billing->subtotal, 2) }}</td>
    </tr>
    <tr>
        <td>ډسکاونټ</td>
        <td>{{ number_format($billing->discount, 2) }}</td>
    </tr>
    <tr>
        <td>ټیکس</td>
        <td>{{ number_format($billing->tax, 2) }}</td>
    </tr>
    <tr style="background:#e0e0e0;">
        <td><strong>ټولټال</strong></td>
        <td><strong>{{ number_format($billing->total, 2) }}</strong></td>
    </tr>
    <tr>
        <td>پیسې ورکړل شوي</td>
        <td>{{ number_format($billing->paid_amount, 2) }}</td>
    </tr>
    <tr style="background:#fff3cd;">
        <td><strong>پاتې پیسې</strong></td>
        <td><strong>{{ number_format($billing->remaining_amount, 2) }}</strong></td>
    </tr>
    </tbody>
</table>

@if($billing->payments->count() > 0)
<br>
<table border="1">
    <thead>
    <tr>
        <th>د پیسو نیټه</th>
        <th>مقدار</th>
        <th>طریقه</th>
    </tr>
    </thead>
    <tbody>
    @foreach($billing->payments as $payment)
        <tr>
            <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
            <td>{{ number_format($payment->amount, 2) }}</td>
            <td>{{ __($payment->method) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif