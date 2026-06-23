@extends('layouts.app')
@section('title', 'Pay — ' . $plan->name)

@section('content')
<a href="{{ url()->previous() }}" class="back-link">← Back</a>

<h1 class="page-title">{{ $plan->name }}</h1>
<p class="page-subtitle">{{ $plan->feeable->name }}</p>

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

{{-- Submission form
<div class="card">
    <div class="card-body">
        <h2 class="card-title">Confirm Your Payment</h2>
        <p style="color:var(--muted);font-size:.88rem;margin-bottom:20px;">
            After completing the UPI payment, enter your details and the transaction reference number below.
        </p>

        <form action="{{ route('payment.submit', $plan) }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Full Name <span class="req">*</span></label>
                <input type="text" name="payer_name"
                       class="form-control @error('payer_name') is-invalid @enderror"
                       value="{{ old('payer_name') }}" placeholder="As on official records" required>
                @error('payer_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="payer_email"
                       class="form-control @error('payer_email') is-invalid @enderror"
                       value="{{ old('payer_email') }}" placeholder="optional">
                @error('payer_email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" name="payer_phone"
                       class="form-control @error('payer_phone') is-invalid @enderror"
                       value="{{ old('payer_phone') }}" placeholder="optional">
                @error('payer_phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">UPI Reference / UTR Number <span class="req">*</span></label>
                <input type="text" name="upi_reference_number"
                       class="form-control @error('upi_reference_number') is-invalid @enderror"
                       value="{{ old('upi_reference_number') }}"
                       placeholder="12-digit transaction ID from your UPI app" required>
                @error('upi_reference_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <p style="font-size:.8rem;color:var(--muted);margin-top:4px;">
                    Find this in your UPI app under transaction history (also called UTR).
                </p>
            </div>

            <button type="submit" class="btn btn-primary">Submit Payment Details</button>
        </form>
    </div>
</div> --}}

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