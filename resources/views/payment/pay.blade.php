@extends('layouts.app')
@section('title', 'Pay — ' . $plan->name)

@section('content')
<a href="{{ url()->previous() }}" class="back-link">← Back</a>

<h1 class="page-title">{{ $plan->name }}</h1>
<p class="page-subtitle">{{ $plan->department->name }} — {{ $plan->service->name }}</p>

{{-- Amount box --}}
<div class="pay-amount-box">
    <div class="label">Amount to Pay</div>
    <div class="amount">₹{{ number_format($plan->amount, 2) }}</div>
</div>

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