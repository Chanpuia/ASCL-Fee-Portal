@extends('layouts.app')
@section('title', 'Pay — ' . $plan->name)

@section('content')
<a href="{{ url()->previous() }}" class="back-link">← Back</a>

<h1 class="page-title">{{ $plan->name }}</h1>
<p class="page-subtitle">{{ $plan->department->name }} — {{ $plan->service->name }}</p>

{{-- Amount box --}}
<div class="pay-amount-box">
    <div class="label">Amount to Pay</div>
    <div class="amount">₹{{ number_format($lateFee['total'], 2) }}</div>
</div>

{{-- Late fee breakdown --}}
@if($lateFee['is_overdue'])
<div class="late-fee-box">
    <div class="late-fee-header">
        <span class="late-fee-icon">⚠</span>
        <span>Payment overdue by <strong>{{ $lateFee['days_overdue'] }} day(s)</strong></span>
    </div>
    <table class="late-fee-table">
        <tbody>
            @foreach($lateFee['breakdown'] as $line)
            <tr class="lf-row lf-row--{{ $line['type'] }}">
                <td class="lf-label">
                    {{ $line['label'] }}
                    @if($line['note'])
                        <span class="lf-note">{{ $line['note'] }}</span>
                    @endif
                </td>
                <td class="lf-amount">
                    @if($line['amount'] !== null)
                        ₹{{ number_format($line['amount'], 2) }}
                    @else
                        —
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="lf-row lf-row--total">
                <td class="lf-label">Total Due</td>
                <td class="lf-amount">₹{{ number_format($lateFee['total'], 2) }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@elseif($lateFee['has_subscription'] && $lateFee['due_date'])
<p class="due-date-note">
    Due date: {{ $lateFee['due_date']->format('d M Y') }}
    @if($lateFee['on_time_note'] ?? null)
        &nbsp;·&nbsp; {{ $lateFee['on_time_note'] }}
    @endif
</p>
@endif

{{-- UPI / QR section --}}
<div class="upi-box">
    <p style="font-weight:600;margin-bottom:14px;">Scan to Pay via UPI</p>
    <img src="{{ asset($qrPath) }}" alt="UPI QR Code">

    <div class="upi-divider">or pay to UPI ID</div>

    <div class="upi-id-row">
        <code id="upiIdText">{{ $upiId }}</code>
        <button class="btn btn-outline" onclick="copyUpi()">Copy</button>
    </div>
    <p style="font-size:.8rem;color:var(--muted);margin-top:10px;">
        Open any UPI app (PhonePe, GPay, Paytm, BHIM) and scan the QR or enter the UPI ID above.
    </p>
</div>

{{-- After payment instruction --}}
<div class="pay-notice">
    <strong>After completing your payment</strong>, please inform ASCL at
    <a href="mailto:smartcityaizawl@gmail.com">smartcityaizawl@gmail.com</a>
    or call <strong>0389 2335554</strong> with your UPI transaction reference number.
    Your subscription status will be updated once payment is confirmed.
</div>

<script>
function copyUpi() {
    const id = document.getElementById('upiIdText').textContent;
    navigator.clipboard.writeText(id).then(() => {
        const btn = event.target;
        btn.textContent = 'Copied!';
        setTimeout(() => btn.textContent = 'Copy', 2000);
    });
}
</script>
@endsection